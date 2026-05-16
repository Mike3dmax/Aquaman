<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DocumentType;
use App\Models\Payment;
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
            'revenue_today' => Payment::paid()
                ->whereDate('paid_at', today())
                ->sum('amount'),
            'revenue_this_month' => Payment::paid()
                ->whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->sum('amount'),
            'pending_payments' => RequestModel::where('status', 'approved')
                ->whereHas('documentType', fn($q) => $q->where('fee', '>', 0))
                ->whereHas('payment', fn($q) => $q->where('status', 'pending'))
                ->count(),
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
        $query = RequestModel::with(['user', 'documentType', 'payment']);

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
        $request->load(['user', 'documentType', 'payment.collector', 'approver']);
        return view('admin.requests.show', compact('request'));
    }

    public function updateStatus(\Illuminate\Http\Request $httpRequest, RequestModel $request)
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

        $request->update($data);

        return back()->with('success', "Request marked as {$validated['status']}.");
    }

    public function markAsPaid(\Illuminate\Http\Request $httpRequest, RequestModel $request)
    {
        $validated = $httpRequest->validate([
            'or_number' => 'required|string|max:50',
        ]);

        if (!$request->payment) {
            return back()->with('error', 'No payment record found for this request.');
        }

        $request->payment->update([
            'status' => 'paid',
            'method' => 'cash',
            'or_number' => $validated['or_number'],
            'collected_by' => Auth::id(),
            'paid_at' => now(),
        ]);

        $request->update(['status' => 'ready']);

        return back()->with('success', "Payment recorded. O.R. #{$validated['or_number']} — Document is now ready for printing.");
    }

    public function generatePdf(RequestModel $request)
    {
        if (!$request->isReadyForPdf()) {
            return back()->with('error', 'Payment must be completed before generating the PDF.');
        }

        $request->load(['user', 'documentType', 'approver', 'payment']);
        $pdf = Pdf::loadView('pdfs.certificate', [
            'request' => $request,
        ]);

        $filename = "{$request->reference_code}.pdf";
        return $pdf->download($filename);
    }

    public function residents()
    {
        $residents = User::where('role', 'resident')
            ->withCount('requests')
            ->latest()
            ->paginate(15);
        return view('admin.residents.index', compact('residents'));
    }

    public function settings()
    {
        $documentTypes = DocumentType::all();
        $groupedTypes = $documentTypes->groupBy('category');
        return view('admin.settings', compact('documentTypes', 'groupedTypes'));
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

    public function editRequest(RequestModel $request)
    {
        $request->load(['user', 'documentType', 'payment']);
        $documentTypes = DocumentType::where('is_active', true)->get();
        return view('admin.requests.edit', compact('request', 'documentTypes'));
    }

    public function updateRequest(\Illuminate\Http\Request $httpRequest, RequestModel $request)
    {
        $validated = $httpRequest->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'purpose' => 'required|string|max:500',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $request->update([
            'document_type_id' => $validated['document_type_id'],
            'purpose' => $validated['purpose'],
            'admin_notes' => $validated['admin_notes'] ?? $request->admin_notes,
        ]);

        return redirect()->route('admin.requests.index')
            ->with('success', 'Request updated successfully.');
    }

    public function destroyRequest(RequestModel $request)
    {
        $reference = $request->reference_code;
        $request->payment()?->delete();
        $request->delete();

        return redirect()->route('admin.requests.index')
            ->with('success', "Request {$reference} deleted successfully.");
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

    public function showAnnouncement(Announcement $announcement)
    {
        return response()->json($announcement);
    }

    public function updateAnnouncement(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'published_at' => $request->boolean('publish') ? now() : null,
        ]);

        return back()->with('success', 'Announcement updated successfully.');
    }

    public function destroyAnnouncement(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Announcement deleted successfully.');
    }
}
