<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\Request as RequestModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RequestController extends Controller
{
    public function index()
    {
        $requests = RequestModel::with(['documentType'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('resident.requests.index', compact('requests'));
    }

    public function create()
    {
        $documentTypes = DocumentType::where('is_active', true)->get();
        return view('resident.requests.create', compact('documentTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'purpose' => 'required|string|max:500',
        ]);

        $docType = DocumentType::findOrFail($validated['document_type_id']);

        $requestModel = RequestModel::create([
            'user_id' => Auth::id(),
            'document_type_id' => $docType->id,
            'purpose' => $validated['purpose'],
            'status' => 'pending',
            'reference_code' => $this->generateReferenceCode(),
        ]);

        if ($docType->fee > 0) {
            $requestModel->payment()->create([
                'amount' => $docType->fee,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('resident.requests.show', $requestModel)
            ->with('success', 'Request submitted successfully!');
    }

    public function show(RequestModel $request)
    {
        if ($request->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->load(['documentType', 'payment', 'approver']);
        return view('resident.requests.show', compact('request'));
    }

    private function generateReferenceCode(): string
    {
        $year = now()->year;
        $random = strtoupper(Str::random(5));

        do {
            $code = "BRG-{$year}-{$random}";
        } while (RequestModel::where('reference_code', $code)->exists());

        return $code;
    }
}
