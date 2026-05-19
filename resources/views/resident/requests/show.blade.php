@extends('layouts.app')

@section('title', 'Request Details')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ userIsAdmin() ? route('admin.requests.index') : route('resident.requests.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back</a>
                <h1 class="text-2xl font-bold text-gray-800 mt-1">Request Status</h1>
            </div>
            <span class="text-sm font-mono text-gray-500 bg-gray-100 px-3 py-1.5 rounded-lg">{{ $request->reference_code }}</span>
        </div>

        @if($request->status === 'released' || $request->status === 'ready')
            <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4 flex items-center gap-3">
                <svg class="w-6 h-6 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <p class="text-sm font-medium text-green-800">
                        @if($request->status === 'ready')
                            Your document is ready for pickup at the Barangay Hall.
                        @else
                            Your document has been released.
                        @endif
                    </p>
                    @if($request->payment?->or_number)
                        <p class="text-xs text-green-600 mt-0.5">O.R. #{{ $request->payment->or_number }}</p>
                    @endif
                </div>
            </div>
        @endif

        @if($request->status === 'approved' && $request->documentType->fee > 0)
            <div class="mb-6 bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-center gap-3">
                <svg class="w-6 h-6 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <p class="text-sm font-medium text-amber-800">Your request has been approved!</p>
                    <p class="text-xs text-amber-600 mt-0.5">Please proceed to the Barangay Hall to pay <strong>₱{{ number_format($request->payment->amount, 2) }}</strong> and collect your document. Bring your reference code: <strong>{{ $request->reference_code }}</strong></p>
                </div>
            </div>
        @endif

        {{-- Timeline --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-6">
            <div class="p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Progress Timeline</h2>
                <div class="relative">
                    <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                    <div class="space-y-6">
                        @php
                            $paymentDone = $request->payment?->status === 'paid';
                            $approvedDone = in_array($request->status, ['approved', 'ready', 'released']);
                            $readyDone = in_array($request->status, ['ready', 'released']);
                            $releasedDone = $request->status === 'released';
                        @endphp
                        <div class="relative pl-10">
                            <div class="absolute left-2.5 w-3 h-3 rounded-full bg-amber-500 border-2 border-white shadow"></div>
                            <p class="text-sm font-medium text-gray-800">Submitted</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($request->created_at)->format('F d, Y h:i A') }}</p>
                        </div>

                        @if($request->status === 'rejected')
                            <div class="relative pl-10">
                                <div class="absolute left-2.5 w-3 h-3 rounded-full bg-red-500 border-2 border-white shadow"></div>
                                <p class="text-sm font-medium text-red-600">Rejected</p>
                                @if($request->admin_notes)
                                    <p class="text-xs text-gray-500 mt-1">Reason: {{ $request->admin_notes }}</p>
                                @endif
                            </div>
                        @else
                            <div class="relative pl-10">
                                <div class="absolute left-2.5 w-3 h-3 rounded-full {{ $approvedDone ? 'bg-green-500' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                <p class="text-sm font-medium {{ $approvedDone ? 'text-gray-800' : 'text-gray-400' }}">Approved</p>
                                @if($request->approved_at)
                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($request->approved_at)->format('F d, Y h:i A') }}</p>
                                @endif
                            </div>

                            @if($request->documentType->fee > 0)
                            <div class="relative pl-10">
                                <div class="absolute left-2.5 w-3 h-3 rounded-full {{ $paymentDone ? 'bg-emerald-500' : ($approvedDone ? 'bg-amber-400 animate-pulse' : 'bg-gray-300') }} border-2 border-white shadow"></div>
                                <p class="text-sm font-medium {{ $paymentDone ? 'text-gray-800' : ($approvedDone ? 'text-amber-700' : 'text-gray-400') }}">Payment</p>
                                @if($paymentDone)
                                    <p class="text-xs text-gray-500">{{ $request->payment->paid_at ? \Carbon\Carbon::parse($request->payment->paid_at)->format('F d, Y h:i A') : '' }}</p>
                                    <p class="text-xs text-gray-400">O.R. #{{ $request->payment->or_number }}</p>
                                @elseif($approvedDone)
                                    <p class="text-xs text-amber-600 font-medium">Awaiting payment at Barangay Hall</p>
                                @endif
                            </div>
                            @endif

                            <div class="relative pl-10">
                                <div class="absolute left-2.5 w-3 h-3 rounded-full {{ $readyDone ? 'bg-blue-500' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                <p class="text-sm font-medium {{ $readyDone ? 'text-gray-800' : 'text-gray-400' }}">Ready for Pickup</p>
                            </div>

                            <div class="relative pl-10">
                                <div class="absolute left-2.5 w-3 h-3 rounded-full {{ $releasedDone ? 'bg-gray-800' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                <p class="text-sm font-medium {{ $releasedDone ? 'text-gray-800' : 'text-gray-400' }}">Released</p>
                                @if($request->released_at)
                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($request->released_at)->format('F d, Y h:i A') }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Info --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100 mb-4">Document Info</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Type</span><span class="font-medium text-gray-800">{{ $request->documentType->name }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Fee</span><span class="font-medium text-gray-800">₱{{ number_format($request->documentType->fee, 2) }}</span></div>
                    @if($request->payment)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Payment</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $request->payment->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ ucfirst($request->payment->status) }}</span>
                        </div>
                        @if($request->payment->or_number)
                            <div class="flex justify-between"><span class="text-gray-500">O.R. #</span><span class="font-mono font-medium text-gray-800">{{ $request->payment->or_number }}</span></div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100 mb-4">Purpose & Notes</h2>
                <div class="space-y-3 text-sm">
                    <div><span class="text-gray-500">Purpose</span><p class="font-medium text-gray-800 mt-0.5">{{ $request->purpose }}</p></div>
                    @if($request->admin_notes)
                        <div><span class="text-gray-500">Admin Remarks</span><p class="font-medium text-gray-800 mt-0.5">{{ $request->admin_notes }}</p></div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Supporting Documents --}}
        @if($request->supporting_documents && count($request->supporting_documents) > 0)
        <div class="bg-white rounded-xl border border-gray-200 p-6 mt-4">
            <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100 mb-4">Uploaded Documents</h2>
            <div class="space-y-2">
                @foreach($request->supporting_documents as $doc)
                    <a href="{{ asset('storage/' . $doc['path']) }}" target="_blank" class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors border border-gray-200">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <span class="text-sm text-gray-700 flex-1">{{ $doc['original_name'] }}</span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
@endsection
