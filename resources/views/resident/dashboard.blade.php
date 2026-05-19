@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Welcome back, {{ Auth::user()->name }}</h1>
            <p class="text-gray-500 text-sm mt-1">Track your document requests in real-time.</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</span>
                    <span class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Pending</span>
                    <span class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Awaiting review</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-green-600 uppercase tracking-wider">Approved</span>
                    <span class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-green-600">{{ $stats['approved'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Ready for payment</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Ready</span>
                    <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-blue-600">{{ $stats['released'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Completed & released</p>
            </div>
        </div>

        {{-- Recent Requests --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">Recent Requests</h2>
                <a href="{{ route('resident.requests.index') }}" class="text-sm font-medium text-primary-800 hover:text-primary-700">View All</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentRequests as $req)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $req->document_type_name }}</p>
                                <p class="text-xs text-gray-500">Ref: {{ $req->reference_code }} &middot; {{ \Carbon\Carbon::parse($req->created_at)->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            @php
                                $badge = match($req->status) {
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'approved' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'ready' => 'bg-blue-100 text-blue-800',
                                    'released' => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ ucfirst($req->status) }}</span>
                            <a href="{{ route('resident.requests.show', $req->id) }}" class="text-sm text-primary-800 hover:text-primary-700 font-medium">View</a>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-12 text-center text-gray-500">
                        <p class="mb-2">No requests yet.</p>
                        <a href="{{ route('resident.requests.create') }}" class="inline-flex items-center text-sm font-medium text-primary-800 hover:text-primary-700">Submit your first request &rarr;</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
