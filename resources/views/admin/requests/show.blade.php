@extends('layouts.app')

@section('title', 'Request #' . $request->reference_code)

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('admin.requests.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to requests</a>
                <h1 class="text-2xl font-bold text-gray-800 mt-1">Request Review</h1>
            </div>
            <span class="text-sm font-mono text-gray-500 bg-gray-100 px-3 py-1 rounded-lg">{{ $request->reference_code }}</span>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Main Info --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4">Resident Information</h2>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-14 h-14 rounded-full bg-primary-100 flex items-center justify-center text-xl font-bold text-primary-800">{{ substr($request->user->name, 0, 1) }}</div>
                        <div>
                            <p class="font-semibold text-gray-800 text-lg">{{ $request->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $request->user->email }}</p>
                            @if($request->user->phone)
                                <p class="text-sm text-gray-500">{{ $request->user->phone }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div><span class="text-gray-500">Birthdate</span><p class="font-medium text-gray-800">{{ $request->user->birthdate ? $request->user->birthdate->format('M d, Y') : 'N/A' }}</p></div>
                        <div><span class="text-gray-500">Address</span><p class="font-medium text-gray-800">{{ $request->user->full_address }}</p></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4">Request Details</h2>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div><span class="text-gray-500">Document Type</span><p class="font-medium text-gray-800">{{ $request->documentType->name }}</p></div>
                        <div>
                            <span class="text-gray-500">Status</span>
                            @php
                                $badge = match($request->status) {
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'approved' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'ready' => 'bg-blue-100 text-blue-800',
                                    'released' => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }} ml-2">{{ ucfirst($request->status) }}</span>
                        </div>
                        <div class="col-span-2"><span class="text-gray-500">Purpose</span><p class="font-medium text-gray-800">{{ $request->purpose }}</p></div>
                        @if($request->payment)
                            <div><span class="text-gray-500">Fee</span><p class="font-medium text-gray-800">₱{{ number_format($request->payment->amount, 2) }}</p></div>
                            <div><span class="text-gray-500">Payment</span><p class="font-medium text-gray-800 capitalize">{{ $request->payment->status }}</p></div>
                        @endif
                        @if($request->approved_at)
                            <div><span class="text-gray-500">Approved by</span><p class="font-medium text-gray-800">{{ $request->approver->name ?? 'N/A' }} on {{ $request->approved_at->format('M d, Y h:i A') }}</p></div>
                        @endif
                        @if($request->released_at)
                            <div><span class="text-gray-500">Released</span><p class="font-medium text-gray-800">{{ $request->released_at->format('M d, Y h:i A') }}</p></div>
                        @endif
                    </div>
                    @if($request->admin_notes)
                        <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                            <span class="text-xs text-gray-500">Admin Notes</span>
                            <p class="text-sm text-gray-800 mt-1">{{ $request->admin_notes }}</p>
                        </div>
                    @endif
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4">Update Status</h2>
                    <form action="{{ route('admin.requests.update-status', $request) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Change status to:</label>
                            <div class="flex flex-wrap gap-2">
                                @if($request->status === 'pending')
                                    <button type="submit" name="status" value="approved" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">Approve</button>
                                    <button type="submit" name="status" value="rejected" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">Reject</button>
                                @endif
                                @if($request->status === 'approved')
                                    <button type="submit" name="status" value="ready" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">Mark as Ready</button>
                                @endif
                                @if($request->status === 'ready')
                                    <button type="submit" name="status" value="released" class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-gray-900 transition-colors">Mark as Released</button>
                                @endif
                            </div>
                        </div>
                        <div>
                            <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">Admin Notes (optional)</label>
                            <textarea id="admin_notes" name="admin_notes" rows="2" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" placeholder="Add a note...">{{ $request->admin_notes }}</textarea>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4">Actions</h2>
                    <div class="space-y-3">
                        <a href="{{ route('admin.requests.pdf', $request) }}" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors {{ !in_array($request->status, ['approved', 'ready', 'released']) ? 'opacity-50 pointer-events-none' : '' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Generate PDF
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4">Timeline</h2>
                    <div class="relative">
                        <div class="absolute left-3 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                        <div class="space-y-4">
                            <div class="relative pl-10">
                                <div class="absolute left-1.5 w-3 h-3 rounded-full bg-amber-500 border-2 border-white shadow"></div>
                                <p class="text-sm font-medium text-gray-800">Submitted</p>
                                <p class="text-xs text-gray-500">{{ $request->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                            @if($request->status === 'rejected')
                                <div class="relative pl-10">
                                    <div class="absolute left-1.5 w-3 h-3 rounded-full bg-red-500 border-2 border-white shadow"></div>
                                    <p class="text-sm font-medium text-red-600">Rejected</p>
                                </div>
                            @else
                                <div class="relative pl-10">
                                    <div class="absolute left-1.5 w-3 h-3 rounded-full {{ in_array($request->status, ['approved', 'ready', 'released']) ? 'bg-green-500' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                    <p class="text-sm font-medium {{ in_array($request->status, ['approved', 'ready', 'released']) ? 'text-gray-800' : 'text-gray-400' }}">Approved</p>
                                </div>
                                <div class="relative pl-10">
                                    <div class="absolute left-1.5 w-3 h-3 rounded-full {{ in_array($request->status, ['ready', 'released']) ? 'bg-blue-500' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                    <p class="text-sm font-medium {{ in_array($request->status, ['ready', 'released']) ? 'text-gray-800' : 'text-gray-400' }}">Ready for Pickup</p>
                                </div>
                                <div class="relative pl-10">
                                    <div class="absolute left-1.5 w-3 h-3 rounded-full {{ $request->status === 'released' ? 'bg-gray-800' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                    <p class="text-sm font-medium {{ $request->status === 'released' ? 'text-gray-800' : 'text-gray-400' }}">Released</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
