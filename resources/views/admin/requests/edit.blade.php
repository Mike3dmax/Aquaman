@extends('layouts.app')

@section('title', 'Edit Request')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('admin.requests.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to queue</a>
                <h1 class="text-2xl font-bold text-gray-800 mt-1">Edit Request</h1>
                <p class="text-gray-500 text-sm mt-1">{{ $request->reference_code }} &middot; {{ $request->user->name ?? 'Unknown' }}</p>
            </div>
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

        <form action="{{ route('admin.requests.update', $request->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100">Resident Information</h2>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center text-lg font-bold text-primary-800">{{ substr($request->user->name, 0, 1) }}</div>
                    <div>
                        <p class="font-medium text-gray-800">{{ $request->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $request->user->email ?? '' }} &middot; {{ $request->user->phone ?? 'No phone' }}</p>
                        <p class="text-sm text-gray-500">{{ getFullAddress($request->user) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100">Document & Purpose</h2>

                <div>
                    <label for="document_type_id" class="block text-sm font-medium text-gray-700 mb-1">Document Type</label>
                    <select id="document_type_id" name="document_type_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                        @foreach($documentTypes as $doc)
                            <option value="{{ $doc->id }}" {{ $request->document_type_id === $doc->id ? 'selected' : '' }}>
                                {{ $doc->name }} (₱{{ number_format($doc->fee, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('document_type_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="purpose" class="block text-sm font-medium text-gray-700 mb-1">Purpose</label>
                    <textarea id="purpose" name="purpose" rows="3" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" required>{{ old('purpose', $request->purpose) }}</textarea>
                    @error('purpose')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">Admin Remarks</label>
                    <textarea id="admin_notes" name="admin_notes" rows="2" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" placeholder="Internal notes or reason for rejection...">{{ old('admin_notes', $request->admin_notes) }}</textarea>
                    @error('admin_notes')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @if($request->documentType->fee > 0 || $request->or_number)
            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-3">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100">Payment</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">Amount</span><p class="font-medium text-gray-800">₱{{ number_format($request->documentType->fee, 2) }}</p></div>
                    <div>
                        <span class="text-gray-500">Status</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium ml-1 {{ filled($request->paid_at) ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ filled($request->paid_at) ? 'Paid' : 'Unpaid' }}</span>
                    </div>
                    @if($request->or_number)
                        <div><span class="text-gray-500">O.R. #</span><p class="font-medium text-gray-800 font-mono">{{ $request->or_number }}</p></div>
                    @endif
                    @if($request->paid_at)
                        <div><span class="text-gray-500">Paid at</span><p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($request->paid_at)->format('M d, Y h:i A') }}</p></div>
                    @endif
                </div>
            </div>
            @endif

            <div class="flex items-center justify-between">
                <button type="button" onclick="if(confirm('Delete request {{ $request->reference_code }}? This cannot be undone.')) document.getElementById('delete-form').submit()" class="px-4 py-2.5 text-sm font-medium text-red-600 bg-white border border-red-300 rounded-lg hover:bg-red-50 transition-colors">
                    Delete Request
                </button>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.requests.show', $request->id) }}" class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Cancel</a>
                    <button type="submit" class="px-6 py-2.5 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">Save Changes</button>
                </div>
            </div>
        </form>

        <form id="delete-form" action="{{ route('admin.requests.destroy', $request->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
@endsection
