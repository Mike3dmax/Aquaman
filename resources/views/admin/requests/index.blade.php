@extends('layouts.app')

@section('title', 'Request Queue')

@section('content')
    <div class="max-w-7xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Request Queue</h1>
            <p class="text-gray-500 text-sm mt-1">Real-time queue of all incoming document requests. Process, approve, and manage payments.</p>
        </div>

        {{-- Quick Stats --}}
        <div class="grid grid-cols-5 gap-3 mb-6">
            @foreach(['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'ready' => 'Ready', 'released' => 'Released'] as $val => $label)
                <a href="{{ route('admin.requests.index', array_filter(['status' => $val ?: null, 'search' => request('search')])) }}"
                   class="text-center p-3 rounded-xl border transition-all {{ request('status', '') === $val ? 'bg-primary-800 text-white border-primary-800 shadow-md' : 'bg-white text-gray-600 border-gray-200 hover:border-primary-300 hover:bg-gray-50' }}">
                    <span class="block text-lg font-bold">{{ DB::table('requests')->when($val, fn($q) => $q->where('status', $val))->count() }}</span>
                    <span class="text-xs">{{ $label }}</span>
                </a>
            @endforeach
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                    <select name="status" class="rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Search</label>
                    <input type="text" name="search" placeholder="Name or reference code..." value="{{ request('search') }}" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <button type="submit" class="px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">Filter</button>
                @if(request()->anyFilled(['status', 'search']))
                    <a href="{{ route('admin.requests.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Clear</a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ref #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Resident</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fee</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($requests as $req)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-800">{{ $req->reference_code }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-xs font-semibold text-primary-800">{{ substr($req->user_name, 0, 1) }}</div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-800">{{ $req->user_name }}</p>
                                            @php $addrParts = $req->user_address_details ? (array)json_decode($req->user_address_details) : []; @endphp
                                            <p class="text-xs text-gray-500">{{ !empty($addrParts) ? implode(', ', array_filter([$addrParts['purok']??null,$addrParts['barangay']??null,$addrParts['municipality']??null,$addrParts['province']??null])) : 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $req->document_type_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($req->document_type_fee > 0)
                                        <span class="font-medium text-gray-800">₱{{ number_format($req->document_type_fee, 2) }}</span>
                                        @if($req->or_number)
                                            <span class="text-xs ml-1 text-green-600">(Paid)</span>
                                        @elseif($req->document_type_fee > 0 && in_array($req->status, ['approved', 'ready', 'released']))
                                            <span class="text-xs ml-1 text-amber-600">(Unpaid)</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">Free</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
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
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        @if($req->status === 'pending')
                                            <form action="{{ route('admin.requests.update-status', $req->id) }}" method="POST" class="inline" onsubmit="return confirm('Approve this request?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" name="status" value="approved" class="p-2 text-green-600 hover:text-white hover:bg-green-600 rounded-lg transition-colors" title="Approve">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.requests.update-status', $req->id) }}" method="POST" class="inline" onsubmit="return confirm('Reject this request?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" name="status" value="rejected" class="p-2 text-red-500 hover:text-white hover:bg-red-500 rounded-lg transition-colors" title="Reject">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.requests.show', $req->id) }}" class="p-2 text-gray-500 hover:text-primary-800 hover:bg-primary-50 rounded-lg transition-colors" title="View">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <a href="{{ route('admin.requests.edit', $req->id) }}" class="p-2 text-gray-500 hover:text-amber-700 hover:bg-amber-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <button type="button" onclick="if(confirm('Delete request {{ $req->reference_code }}? This cannot be undone.')) document.getElementById('delete-{{ $req->id }}').submit()" class="p-2 text-gray-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                        <form id="delete-{{ $req->id }}" action="{{ route('admin.requests.destroy', $req->id) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">No requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($requests->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
