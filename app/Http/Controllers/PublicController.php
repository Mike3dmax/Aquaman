<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function welcome()
    {
        $documentTypes = DB::table('document_types')->where('is_active', true)->get();
        $announcements = DB::table('announcements')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('landing.welcome', compact('documentTypes', 'announcements'));
    }

    public function trackRequest(Request $request)
    {
        $request->validate(['code' => 'required|string|max:20']);

        $req = DB::table('requests')
            ->join('document_types', 'requests.document_type_id', '=', 'document_types.id')
            ->join('users', 'requests.user_id', '=', 'users.id')
            ->select(
                'requests.*',
                'document_types.name as document_type_name',
                'document_types.fee as document_type_fee',
                'users.name as user_name'
            )
            ->where('requests.reference_code', $request->code)
            ->first();

        if (!$req) {
            return back()->with('error', 'No request found with that reference code.');
        }

        $req->documentType = (object) [
            'name' => $req->document_type_name,
            'fee' => $req->document_type_fee,
        ];

        $req->user = (object) [
            'name' => $req->user_name,
        ];

        return back()->with('tracked_request', $req);
    }
}
