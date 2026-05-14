<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DocumentType;
use App\Models\Request as RequestModel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_requests_today' => RequestModel::whereDate('created_at', today())->count(),
            'pending_approvals' => RequestModel::where('status', 'pending')->count(),
            'completed_this_week' => RequestModel::whereIn('status', ['ready', 'released'])
                ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
            'total_residents' => User::where('role', 'resident')->count(),
        ];

        $recentRequests = RequestModel::with(['user', 'documentType'])
            ->latest()
            ->take(10)
            ->get();

        $requestsByType = RequestModel::selectRaw('document_type_id, COUNT(*) as total')
            ->groupBy('document_type_id')
            ->with('documentType')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'requestsByType'));
    }

    public function requests(Request $request)
    {
        $query = RequestModel::with(['user', 'documentType']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->latest()->paginate(15);
        $statuses = ['pending', 'approved', 'rejected', 'ready', 'released'];

        return view('admin.requests.index', compact('requests', 'statuses'));
    }

    public function showRequest(RequestModel $request)
    {
        $request->load(['user', 'documentType', 'payment', 'approver']);
        return view('admin.requests.show', compact('request'));
    }

    public function updateStatus(Request $request, RequestModel $req)
    {
        $validated = $request->validate([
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

        $req->update($data);

        return back()->with('success', "Request marked as {$validated['status']}.");
    }

    public function generatePdf(RequestModel $request)
    {
        if ($request->status !== 'approved' && $request->status !== 'ready' && $request->status !== 'released') {
            return back()->with('error', 'Document must be approved before generating PDF.');
        }

        $request->load(['user', 'documentType', 'approver']);
        $pdf = Pdf::loadView('pdfs.certificate', [
            'request' => $request,
        ]);

        $filename = "{$request->reference_code}.pdf";
        return $pdf->download($filename);
    }

    public function residents()
    {
        $residents = User::where('role', 'resident')->latest()->paginate(15);
        return view('admin.residents.index', compact('residents'));
    }

    public function settings()
    {
        $documentTypes = DocumentType::all();
        return view('admin.settings', compact('documentTypes'));
    }

    public function updateDocumentFee(Request $request, DocumentType $documentType)
    {
        $validated = $request->validate(['fee' => 'required|numeric|min:0']);

        $documentType->update(['fee' => $validated['fee']]);

        return back()->with('success', 'Fee updated successfully.');
    }

    public function announcements()
    {
        $announcements = Announcement::latest()->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'published_at' => $request->boolean('publish') ? now() : null,
        ]);

        return back()->with('success', 'Announcement created successfully.');
    }
}
