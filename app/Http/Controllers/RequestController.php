<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RequestController extends Controller
{
    public function index()
    {
        $requests = DB::table('requests')
            ->join('document_types', 'requests.document_type_id', '=', 'document_types.id')
            ->select('requests.*', 'document_types.name as document_type_name', 'document_types.fee as document_type_fee')
            ->where('requests.user_id', Auth::id())
            ->latest('requests.created_at')
            ->paginate(10);

        return view('resident.requests.index', compact('requests'));
    }

    public function create()
    {
        $documentTypes = DB::table('document_types')->where('is_active', true)->get();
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

        $docType = DB::table('document_types')->where('id', $validated['document_type_id'])->first();
        if (!$docType) abort(404);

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

        $referenceCode = $this->generateReferenceCode();

        $requestId = DB::table('requests')->insertGetId([
            'user_id' => Auth::id(),
            'document_type_id' => $docType->id,
            'purpose' => $validated['purpose'],
            'supporting_documents' => json_encode($supportingDocs),
            'status' => 'pending',
            'reference_code' => $referenceCode,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($docType->fee > 0) {
            DB::table('payments')->insert([
                'request_id' => $requestId,
                'amount' => $docType->fee,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('resident.requests.show', $requestId)
            ->with('success', 'Your request has been submitted! We will notify you once it is reviewed.');
    }

    public function show($id)
    {
        $request = DB::table('requests')
            ->where('id', $id)
            ->select('requests.*')
            ->first();

        if (!$request) abort(404);

        if ($request->user_id !== Auth::id() && !userIsAdmin()) {
            abort(403);
        }

        $request->documentType = DB::table('document_types')->where('id', $request->document_type_id)->first();
        $request->payment = DB::table('payments')->where('request_id', $request->id)->first();
        $request->approver = $request->approved_by ? DB::table('users')->where('id', $request->approved_by)->first() : null;

        if ($request->supporting_documents && is_string($request->supporting_documents)) {
            $request->supporting_documents = json_decode($request->supporting_documents, true);
        }

        return view('resident.requests.show', compact('request'));
    }

    private function generateReferenceCode(): string
    {
        $year = now()->year;
        do {
            $random = strtoupper(Str::random(5));
            $code = "BRG-{$year}-{$random}";
        } while (DB::table('requests')->where('reference_code', $code)->exists());

        return $code;
    }
}
