<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_requests_today' => DB::table('requests')->whereDate('created_at', today())->count(),
            'pending_approvals' => DB::table('requests')->where('status', 'pending')->count(),
            'completed_this_week' => DB::table('requests')
                ->whereIn('status', ['ready', 'released'])
                ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
            'total_residents' => DB::table('users')->where('role', 'resident')->count(),
            'revenue_today' => DB::table('payments')
                ->where('status', 'paid')
                ->whereDate('paid_at', today())
                ->sum('amount'),
            'revenue_this_month' => DB::table('payments')
                ->where('status', 'paid')
                ->whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->sum('amount'),
            'pending_payments' => DB::table('requests')
                ->join('document_types', 'requests.document_type_id', '=', 'document_types.id')
                ->join('payments', 'requests.id', '=', 'payments.request_id')
                ->where('requests.status', 'approved')
                ->where('document_types.fee', '>', 0)
                ->where('payments.status', 'pending')
                ->count(),
        ];

        $recentRequests = DB::table('requests')
            ->join('users', 'requests.user_id', '=', 'users.id')
            ->join('document_types', 'requests.document_type_id', '=', 'document_types.id')
            ->select('requests.*', 'users.name as user_name', 'document_types.name as document_type_name', 'document_types.fee as document_type_fee')
            ->latest('requests.created_at')
            ->take(10)
            ->get();

        $requestsByType = DB::table('requests')
            ->join('document_types', 'requests.document_type_id', '=', 'document_types.id')
            ->select('document_types.name as document_type_name', DB::raw('COUNT(*) as total'))
            ->groupBy('document_types.name')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'requestsByType'));
    }

    public function requests(Request $request)
    {
        $query = DB::table('requests')
            ->join('users', 'requests.user_id', '=', 'users.id')
            ->join('document_types', 'requests.document_type_id', '=', 'document_types.id')
            ->select(
                'requests.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.phone as user_phone',
                'users.address_details as user_address_details',
                'users.birthdate as user_birthdate',
                'document_types.name as document_type_name',
                'document_types.fee as document_type_fee'
            );

        if ($request->filled('status')) {
            $query->where('requests.status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('requests.reference_code', 'like', "%{$search}%")
                    ->orWhere('users.name', 'like', "%{$search}%");
            });
        }

        $requests = $query->orderBy('requests.created_at', 'desc')->paginate(15);
        $statuses = ['pending', 'approved', 'rejected', 'ready', 'released'];

        return view('admin.requests.index', compact('requests', 'statuses'));
    }

    public function showRequest($id)
    {
        $request = DB::table('requests')
            ->where('requests.id', $id)
            ->select('requests.*')
            ->first();

        if (!$request) abort(404);

        $request->user = DB::table('users')->where('id', $request->user_id)->first();
        $request->documentType = DB::table('document_types')->where('id', $request->document_type_id)->first();
        $request->collector = $request->collected_by ? DB::table('users')->where('id', $request->collected_by)->first() : null;
        $request->approver = $request->approved_by ? DB::table('users')->where('id', $request->approved_by)->first() : null;
        if ($request->supporting_documents && is_string($request->supporting_documents)) {
            $request->supporting_documents = json_decode($request->supporting_documents, true);
        }

        return view('admin.requests.show', compact('request'));
    }

    public function updateStatus(Request $httpRequest, $id)
    {
        $validated = $httpRequest->validate([
            'status' => 'required|in:approved,rejected,ready,released',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $data = ['status' => $validated['status']];

        if ($validated['status'] === 'approved') {
            $data['approved_by'] = Auth::id();
            $data['approved_at'] = now();
        }

        if ($validated['status'] === 'released') {
            $data['released_at'] = now();
        }

        if (!empty($validated['admin_notes'])) {
            $data['admin_notes'] = $validated['admin_notes'];
        }

        DB::table('requests')->where('id', $id)->update($data);

        $req = DB::table('requests')->where('id', $id)->first();
        $docType = $req ? DB::table('document_types')->where('id', $req->document_type_id)->first() : null;

        if ($validated['status'] === 'approved' && $docType && $docType->fee > 0) {
            return back()->with('success', "Request approved. Resident has been notified to pay ₱" . number_format($docType->fee, 2) . " at the Barangay Hall.");
        }

        return back()->with('success', "Request marked as {$validated['status']}.");
    }

    public function acceptPayment(Request $httpRequest, $id)
    {
        $validated = $httpRequest->validate([
            'or_number' => 'required|string|max:50|unique:requests,or_number',
        ]);

        $req = DB::table('requests')->where('id', $id)->first();

        if (!$req) abort(404);

        DB::table('requests')->where('id', $id)->update([
            'status' => 'ready',
            'or_number' => $validated['or_number'],
            'collected_by' => Auth::id(),
            'paid_at' => now(),
        ]);

        DB::table('payments')->where('request_id', $id)->update([
            'status' => 'paid',
            'or_number' => $validated['or_number'],
            'collected_by' => Auth::id(),
            'paid_at' => now(),
            'method' => 'cash',
        ]);

        return back()->with('success', 'Cash payment recorded. O.R. #' . $validated['or_number'] . ' — You can now print the document.');
    }

    public function generatePdf($id)
    {
        $request = DB::table('requests')
            ->where('id', $id)
            ->select('requests.*')
            ->first();

        if (!$request) abort(404);

        $request->user = DB::table('users')->where('id', $request->user_id)->first();
        if ($request->user && is_string($request->user->address_details)) {
            $request->user->address_details = json_decode($request->user->address_details, true);
        }
        $request->documentType = DB::table('document_types')->where('id', $request->document_type_id)->first();
        $request->approver = $request->approved_by ? DB::table('users')->where('id', $request->approved_by)->first() : null;

        $fee = $request->documentType->fee ?? 0;

        if ($fee > 0 && !filled($request->paid_at)) {
            return back()->with('error', 'ACCESS DENIED: Payment has not been collected. This document requires a ₱' . number_format($fee, 2) . ' payment before the certificate can be generated. Please record the O.R. number at the Payment Counter first.');
        }

        if (!in_array($request->status, ['approved', 'ready', 'released'])) {
            return back()->with('error', 'ACCESS DENIED: The request must be approved before generating the certificate.');
        }

        $pdf = Pdf::loadView('pdfs.certificate', ['request' => $request]);

        $filename = "{$request->reference_code}.pdf";
        return $pdf->download($filename);
    }

    public function residents()
    {
        $residents = DB::table('users')
            ->where('role', 'resident')
            ->select('users.*')
            ->latest('users.created_at')
            ->paginate(15);

        foreach ($residents as $resident) {
            $resident->requests_count = DB::table('requests')
                ->where('user_id', $resident->id)
                ->count();
        }

        return view('admin.residents.index', compact('residents'));
    }

    public function settings()
    {
        $documentTypes = DB::table('document_types')->get();
        $groupedTypes = $documentTypes->groupBy('category');
        return view('admin.settings', compact('documentTypes', 'groupedTypes'));
    }

    public function updateDocumentFee(Request $request, $id)
    {
        $validated = $request->validate(['fee' => 'required|numeric|min:0']);
        DB::table('document_types')->where('id', $id)->update(['fee' => $validated['fee']]);
        return back()->with('success', 'Fee updated successfully.');
    }

    public function announcements()
    {
        $announcements = DB::table('announcements')->latest('created_at')->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function editRequest($id)
    {
        $request = DB::table('requests')
            ->where('id', $id)
            ->select('requests.*')
            ->first();

        if (!$request) abort(404);

        $request->user = DB::table('users')->where('id', $request->user_id)->first();
        $request->documentType = DB::table('document_types')->where('id', $request->document_type_id)->first();

        $documentTypes = DB::table('document_types')->where('is_active', true)->get();
        return view('admin.requests.edit', compact('request', 'documentTypes'));
    }

    public function updateRequest(Request $httpRequest, $id)
    {
        $validated = $httpRequest->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'purpose' => 'required|string|max:500',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $request = DB::table('requests')->where('id', $id)->first();

        DB::table('requests')->where('id', $id)->update([
            'document_type_id' => $validated['document_type_id'],
            'purpose' => $validated['purpose'],
            'admin_notes' => $validated['admin_notes'] ?? ($request->admin_notes ?? null),
        ]);

        return redirect()->route('admin.requests.index')
            ->with('success', 'Request updated successfully.');
    }

    public function destroyRequest($id)
    {
        $request = DB::table('requests')->where('id', $id)->first();
        if (!$request) abort(404);

        DB::table('payments')->where('request_id', $id)->delete();
        DB::table('requests')->where('id', $id)->delete();

        return redirect()->route('admin.requests.index')
            ->with('success', "Request {$request->reference_code} deleted successfully.");
    }

    public function storeAnnouncement(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        DB::table('announcements')->insert([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'published_at' => $request->boolean('publish') ? now() : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Announcement created successfully.');
    }

    public function showAnnouncement($id)
    {
        $announcement = DB::table('announcements')->where('id', $id)->first();
        if (!$announcement) abort(404);
        return response()->json($announcement);
    }

    public function updateAnnouncement(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        DB::table('announcements')->where('id', $id)->update([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'published_at' => $request->boolean('publish') ? now() : null,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Announcement updated successfully.');
    }

    public function destroyAnnouncement($id)
    {
        DB::table('announcements')->where('id', $id)->delete();
        return back()->with('success', 'Announcement deleted successfully.');
    }
}
