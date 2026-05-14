@extends('layouts.app')

@section('title', 'Request Details')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.requests.index') : route('resident.requests.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to requests</a>
                <h1 class="text-2xl font-bold text-gray-800 mt-1">Request Details</h1>
            </div>
            <span class="text-sm font-mono text-gray-500 bg-gray-100 px-3 py-1 rounded-lg">{{ $request->reference_code }}</span>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-6">
            <div class="p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Timeline</h2>
                <div class="relative">
                    <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                    <div class="space-y-6">
                        <div class="relative pl-10">
                            <div class="absolute left-2.5 w-3 h-3 rounded-full {{ in_array($request->status, ['pending', 'approved', 'rejected', 'ready', 'released']) ? 'bg-amber-500' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                            <p class="text-sm font-medium text-gray-800">Submitted</p>
                            <p class="text-xs text-gray-500">{{ $request->created_at->format('F d, Y h:i A') }}</p>
                        </div>
                        @if($request->status === 'rejected')
                            <div class="relative pl-10">
                                <div class="absolute left-2.5 w-3 h-3 rounded-full bg-red-500 border-2 border-white shadow"></div>
                                <p class="text-sm font-medium text-red-600">Rejected</p>
                                <p class="text-xs text-gray-500">@if($request->admin_notes)Reason: {{ $request->admin_notes }}@endif</p>
                            </div>
                        @else
                            <div class="relative pl-10">
                                <div class="absolute left-2.5 w-3 h-3 rounded-full {{ in_array($request->status, ['approved', 'ready', 'released']) ? 'bg-green-500' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                <p class="text-sm font-medium {{ in_array($request->status, ['approved', 'ready', 'released']) ? 'text-gray-800' : 'text-gray-400' }}">Approved</p>
                                @if($request->approved_at)
                                    <p class="text-xs text-gray-500">{{ $request->approved_at->format('F d, Y h:i A') }}</p>
                                @endif
                            </div>
                            <div class="relative pl-10">
                                <div class="absolute left-2.5 w-3 h-3 rounded-full {{ in_array($request->status, ['ready', 'released']) ? 'bg-blue-500' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                <p class="text-sm font-medium {{ in_array($request->status, ['ready', 'released']) ? 'text-gray-800' : 'text-gray-400' }}">Ready for Pickup</p>
                            </div>
                            <div class="relative pl-10">
                                <div class="absolute left-2.5 w-3 h-3 rounded-full {{ $request->status === 'released' ? 'bg-gray-800' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                <p class="text-sm font-medium {{ $request->status === 'released' ? 'text-gray-800' : 'text-gray-400' }}">Released</p>
                                @if($request->released_at)
                                    <p class="text-xs text-gray-500">{{ $request->released_at->format('F d, Y h:i A') }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="p-6 space-y-4">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100">Information</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">Document</span><p class="font-medium text-gray-800">{{ $request->documentType->name }}</p></div>
                    <div><span class="text-gray-500">Status</span>
                        @php
                            $badge = match($request->status) {
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'approved' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                                'ready' => 'bg-blue-100 text-blue-800',
                                'released' => 'bg-gray-100 text-gray-800',
                            };
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ ucfirst($request->status) }}</span>
                    </div>
                    <div class="col-span-2"><span class="text-gray-500">Purpose</span><p class="font-medium text-gray-800">{{ $request->purpose }}</p></div>
                    @if($request->admin_notes)
                        <div class="col-span-2"><span class="text-gray-500">Admin Notes</span><p class="font-medium text-gray-800">{{ $request->admin_notes }}</p></div>
                    @endif
                    @if($request->payment)
                        <div><span class="text-gray-500">Fee</span><p class="font-medium text-gray-800">₱{{ number_format($request->payment->amount, 2) }}</p></div>
                        <div><span class="text-gray-500">Payment Status</span><p class="font-medium text-gray-800 capitalize">{{ $request->payment->status }}</p></div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
