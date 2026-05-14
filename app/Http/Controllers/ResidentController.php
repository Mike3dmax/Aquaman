<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResidentController extends Controller
{
    public function dashboard()
    {
        $recentRequests = RequestModel::with(['documentType'])
            ->where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total' => RequestModel::where('user_id', Auth::id())->count(),
            'pending' => RequestModel::where('user_id', Auth::id())->where('status', 'pending')->count(),
            'approved' => RequestModel::where('user_id', Auth::id())->where('status', 'approved')->count(),
            'released' => RequestModel::where('user_id', Auth::id())->where('status', 'released')->count(),
        ];

        return view('resident.dashboard', compact('recentRequests', 'stats'));
    }
}
