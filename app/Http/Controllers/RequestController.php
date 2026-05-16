<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\Request as RequestModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
        $groupedTypes = $documentTypes->groupBy('category');
        return view('resident.requests.create', compact('documentTypes', 'groupedTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'purpose' => 'required|string|max:500',
            'supporting_documents.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $docType = DocumentType::findOrFail($validated['document_type_id']);

        $supportingDocs = [];
        if ($request->hasFile('supporting_documents')) {
            foreach ($request->file('supporting_documents') as $file) {
                $path = $file->store('supporting-docs/' . Auth::id(), 'public');
                $supportingDocs[] = [
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'type' => $file->getMimeType(),
                ];
            }
        }

        $requestModel = RequestModel::create([
            'user_id' => Auth::id(),
            'document_type_id' => $docType->id,
            'purpose' => $validated['purpose'],
            'supporting_documents' => $supportingDocs,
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
            ->with('success', 'Your request has been submitted! We will notify you once it is reviewed.');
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
        do {
            $random = strtoupper(Str::random(5));
            $code = "BRG-{$year}-{$random}";
        } while (RequestModel::where('reference_code', $code)->exists());

        return $code;
    }
}
