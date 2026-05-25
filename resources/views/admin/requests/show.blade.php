@extends('layouts.app')

@section('title', 'Request #' . $request->reference_code)

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('admin.requests.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to queue</a>
                <h1 class="text-2xl font-bold text-gray-800 mt-1">Review Request</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm font-mono text-gray-500 bg-gray-100 px-3 py-1.5 rounded-lg">{{ $request->reference_code }}</span>
                @php
                    $badge = match($request->status) {
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'approved' => 'bg-green-100 text-green-800',
                        'rejected' => 'bg-red-100 text-red-800',
                        'ready' => 'bg-blue-100 text-blue-800',
                        'released' => 'bg-gray-100 text-gray-800',
                    };
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $badge }}">{{ ucfirst($request->status) }}</span>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Resident Profile --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Resident Profile
                    </h2>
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
                    <div class="grid grid-cols-2 gap-4 text-sm bg-gray-50 rounded-lg p-4">
                        <div><span class="text-gray-500">Age</span><p class="font-medium text-gray-800">{{ getUserAge($request->user) ?? 'N/A' }}</p></div>
                        <div><span class="text-gray-500">Birthdate</span><p class="font-medium text-gray-800">{{ formatUserBirthdate($request->user, 'M d, Y') ?? 'N/A' }}</p></div>
                        <div class="col-span-2"><span class="text-gray-500">Full Address</span><p class="font-medium text-gray-800">{{ getFullAddress($request->user) }}</p></div>
                        @php $addr = getAddressDetails($request->user); @endphp
                        @if(!empty($addr['purok']))
                            <div><span class="text-gray-500">Purok / Zone</span><p class="font-medium text-gray-800">{{ $addr['purok'] }}</p></div>
                        @endif
                    </div>
                </div>

                {{-- Request Details --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Request Details
                    </h2>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div><span class="text-gray-500">Document Type</span><p class="font-medium text-gray-800">{{ $request->documentType->name }}</p></div>
                        <div><span class="text-gray-500">Fee</span><p class="font-medium text-gray-800">₱{{ number_format($request->documentType->fee, 2) }}</p></div>
                        <div class="col-span-2"><span class="text-gray-500">Purpose</span><p class="font-medium text-gray-800">{{ $request->purpose }}</p></div>
                        @if($request->approved_at)
                            <div><span class="text-gray-500">Approved by</span><p class="font-medium text-gray-800">{{ $request->approver->name ?? 'N/A' }}</p></div>
                            <div><span class="text-gray-500">Approved at</span><p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($request->approved_at)->format('M d, Y h:i A') }}</p></div>
                        @endif
                        @if($request->released_at)
                            <div><span class="text-gray-500">Released</span><p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($request->released_at)->format('M d, Y h:i A') }}</p></div>
                        @endif
                    </div>
                    @if($request->admin_notes)
                        <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <span class="text-xs text-gray-500 font-medium">Admin Notes</span>
                            <p class="text-sm text-gray-800 mt-1">{{ $request->admin_notes }}</p>
                        </div>
                    @endif
                </div>

                {{-- Supporting Documents --}}
                @if($request->supporting_documents && count($request->supporting_documents) > 0)
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        Supporting Documents
                    </h2>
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

                {{-- Workflow Steps --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4">Request Workflow</h2>

                    @php
                        $fee = $request->documentType->fee ?? 0;
                        $isPaid = filled($request->paid_at);
                        $steps = [
                            ['label' => 'Submit', 'done' => true, 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['label' => 'Approve', 'done' => in_array($request->status, ['approved', 'ready', 'released']), 'icon' => 'M5 13l4 4L19 7'],
                            ['label' => 'Pay' . ($fee > 0 ? ' (₱' . number_format($fee, 2) . ')' : ''), 'done' => $fee == 0 || $isPaid, 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                            ['label' => 'Release', 'done' => $request->status === 'released', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                        ];
                        $currentStep = match($request->status) {
                            'pending' => 0,
                            'approved' => 1,
                            'ready' => 2,
                            'released' => 3,
                            default => 0,
                        };
                    @endphp

                    <div class="flex items-center gap-0">
                        @foreach($steps as $i => $step)
                            <div class="flex-1 relative">
                                <div class="flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $step['done'] ? 'bg-green-500 text-white' : ($i === $currentStep ? 'bg-amber-500 text-white ring-2 ring-amber-200' : 'bg-gray-200 text-gray-400') }}">
                                        @if($step['done'])
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        @else
                                            {{ $i + 1 }}
                                        @endif
                                    </div>
                                    <p class="text-xs mt-1 font-medium {{ $step['done'] ? 'text-green-600' : ($i === $currentStep ? 'text-amber-700' : 'text-gray-400') }} text-center leading-tight">{{ $step['label'] }}</p>
                                </div>
                                @if($i < count($steps) - 1)
                                    <div class="absolute top-4 left-[calc(50%+16px)] right-[calc(50%-50%)] h-0.5 {{ $step['done'] && $steps[$i+1]['done'] ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <form action="{{ route('admin.requests.update-status', $request->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="space-y-3">
                                @if($request->status === 'pending')
                                    <div class="flex gap-2">
                                        <button type="submit" name="status" value="approved" class="flex-1 px-4 py-3 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Approve Request
                                        </button>
                                        <button type="submit" name="status" value="rejected" class="flex-1 px-4 py-3 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Reject Request
                                        </button>
                                    </div>
                                @endif
                                @if($request->status === 'approved' && $fee == 0)
                                    <button type="submit" name="status" value="ready" class="w-full px-4 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Mark as Ready for Pickup (Free Document)
                                    </button>
                                @endif
                                <div>
                                    <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">Remarks (optional)</label>
                                    <textarea id="admin_notes" name="admin_notes" rows="2" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" placeholder="Add a note for the resident...">{{ $request->admin_notes }}</textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">

                {{-- Payment Counter --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Payment Counter
                    </h2>

                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Amount Due</span>
                            <span class="font-semibold text-gray-800">₱{{ number_format($request->documentType->fee, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Status</span>
                            @if($isPaid)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Paid</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Unpaid</span>
                            @endif
                        </div>

                        @if($isPaid)
                            <div class="bg-green-50 rounded-lg p-3 border border-green-200 space-y-1 text-sm">
                                <div class="flex justify-between"><span class="text-gray-500">O.R. #</span><span class="font-mono font-medium text-gray-800">{{ $request->or_number }}</span></div>
                                <div class="flex justify-between"><span class="text-gray-500">Paid at</span><span class="text-gray-800">{{ $request->paid_at ? \Carbon\Carbon::parse($request->paid_at)->format('M d, Y h:i A') : 'N/A' }}</span></div>
                                @if($request->collector)
                                    <div class="flex justify-between"><span class="text-gray-500">Collected by</span><span class="text-gray-800">{{ $request->collector->name }}</span></div>
                                @endif
                            </div>
                        @elseif($request->status === 'approved' && $request->documentType->fee > 0)
                            <form action="{{ route('admin.requests.accept-payment', $request->id) }}" method="POST" class="space-y-3 pt-2 border-t border-gray-100">
                                @csrf
                                <div>
                                    <label for="or_number" class="block text-sm font-medium text-gray-700 mb-1">Official Receipt (O.R.) #</label>
                                    <input type="text" id="or_number" name="or_number" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500 font-mono" placeholder="e.g. 12345" required>
                                </div>
                                <p class="text-xs text-gray-500 -mt-1">Collect ₱{{ number_format($request->documentType->fee, 2) }} cash and issue an official receipt.</p>
                                <button type="submit" class="w-full px-4 py-3 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Record Cash Payment & Mark as Ready
                                </button>
                            </form>
                        @elseif($request->documentType->fee === 0.0)
                            <div class="bg-green-50 rounded-lg p-3 border border-green-200 text-center">
                                <p class="text-sm text-green-700 font-medium">Free Document — No payment required</p>
                            </div>
                        @else
                            <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 text-center">
                                <p class="text-sm text-gray-500">Approve the request first to enable payment.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4">Actions</h2>
                    <div class="space-y-3">
                        @if(isRequestReadyForPdf($request))
                            <a href="{{ route('admin.requests.pdf', $request->id) }}" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Generate & Print PDF
                            </a>
                        @else
                            <button disabled class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-gray-300 text-gray-500 text-sm font-medium rounded-lg cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                PDF Locked
                            </button>
                        @endif

                        @if($request->status === 'ready')
                            <form action="{{ route('admin.requests.update-status', $request->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="status" value="released" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-gray-900 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Mark as Released
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Timeline --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 pb-3 border-b border-gray-100 mb-4">Status Timeline</h2>
                    <div class="relative">
                        <div class="absolute left-3 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                        <div class="space-y-5">
                            @foreach([['submitted', 'Submitted', $request->created_at, 'amber'], ['approved', 'Approved', $request->approved_at, 'green'], ['payment', 'Payment Received', $request->paid_at, 'emerald'], ['ready', 'Ready for Pickup', null, 'blue'], ['released', 'Released', $request->released_at, 'gray']] as $step)
                                @php $done = $step[2] !== null || ($step[0] === 'submitted') || ($step[0] === 'ready' && in_array($request->status, ['ready', 'released'])) || ($step[0] === 'approved' && in_array($request->status, ['approved', 'ready', 'released'])) || ($step[0] === 'payment' && $isPaid); @endphp
                                <div class="relative pl-10">
                                    <div class="absolute left-1.5 w-3 h-3 rounded-full {{ $done ? 'bg-' . $step[3] . '-500' : 'bg-gray-300' }} border-2 border-white shadow"></div>
                                    <p class="text-sm font-medium {{ $done ? 'text-gray-800' : 'text-gray-400' }}">{{ $step[1] }}</p>
                                    @if($step[2])
                                        <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($step[2])->format('M d, Y h:i A') }}</p>
                                    @endif
                                    @if($step[0] === 'payment' && $isPaid && $request->or_number)
                                        <p class="text-xs text-gray-400">O.R. #{{ $request->or_number }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
