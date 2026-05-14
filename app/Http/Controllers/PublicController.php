<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DocumentType;
use App\Models\Request as RequestModel;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function welcome()
    {
        $documentTypes = DocumentType::where('is_active', true)->get();
        $announcements = Announcement::published()->latest('published_at')->take(3)->get();

        return view('landing.welcome', compact('documentTypes', 'announcements'));
    }

    public function trackRequest(Request $request)
    {
        $request->validate(['code' => 'required|string|max:20']);

        $req = RequestModel::with(['documentType', 'user'])
            ->where('reference_code', $request->code)
            ->first();

        if (!$req) {
            return back()->with('error', 'No request found with that reference code.');
        }

        return back()->with('tracked_request', $req);
    }
}
