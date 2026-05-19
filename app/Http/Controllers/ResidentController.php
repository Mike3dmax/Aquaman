<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResidentController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $recentRequests = DB::table('requests')
            ->join('document_types', 'requests.document_type_id', '=', 'document_types.id')
            ->select('requests.*', 'document_types.name as document_type_name', 'document_types.fee as document_type_fee')
            ->where('requests.user_id', $userId)
            ->latest('requests.created_at')
            ->take(5)
            ->get();

        $stats = [
            'total' => DB::table('requests')->where('user_id', $userId)->count(),
            'pending' => DB::table('requests')->where('user_id', $userId)->where('status', 'pending')->count(),
            'approved' => DB::table('requests')->where('user_id', $userId)->where('status', 'approved')->count(),
            'released' => DB::table('requests')->where('user_id', $userId)->where('status', 'released')->count(),
        ];

        return view('resident.dashboard', compact('recentRequests', 'stats'));
    }
}
