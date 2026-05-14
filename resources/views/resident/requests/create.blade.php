@extends('layouts.app')

@section('title', 'New Request')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Request a Document</h1>
            <p class="text-gray-500 text-sm mt-1">Fill out the form below to request a barangay document.</p>
        </div>

        <form action="{{ route('resident.requests.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100">Select Document</h2>

                <div class="grid gap-4">
                    @foreach($documentTypes as $doc)
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="document_type_id" value="{{ $doc->id }}" class="peer sr-only" {{ old('document_type_id') == $doc->id ? 'checked' : '' }} required>
                            <div class="p-4 border-2 border-gray-200 rounded-xl hover:border-primary-300 peer-checked:border-primary-800 peer-checked:bg-primary-50 transition-all">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800 peer-checked:text-primary-800">{{ $doc->name }}</p>
                                        <p class="text-sm text-gray-500 mt-0.5">{{ $doc->description }}</p>
                                        @if($doc->requirements_text)
                                            <p class="text-xs text-gray-400 mt-1">Requirements: {{ $doc->requirements_text }}</p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-800 peer-checked:text-primary-800">₱{{ number_format($doc->fee, 2) }}</p>
                                        <p class="text-xs text-gray-400">Fee</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('document_type_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100">Purpose</h2>

                <div>
                    <label for="purpose" class="block text-sm font-medium text-gray-700 mb-1">State your purpose</label>
                    <textarea id="purpose" name="purpose" rows="3" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" placeholder="e.g., For employment requirement, For school enrollment, etc." required>{{ old('purpose') }}</textarea>
                    @error('purpose')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100 mb-4">Request Summary</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600"><span>Document Fee</span><span id="summary-fee">₱0.00</span></div>
                    <div class="border-t border-gray-100 pt-2 flex justify-between font-semibold text-gray-800"><span>Total</span><span id="summary-total">₱0.00</span></div>
                </div>
            </div>

            <div class="flex items-center gap-3 justify-end">
                <a href="{{ route('resident.requests.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">Submit Request</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('input[name="document_type_id"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const card = this.closest('label');
            const feeText = card.querySelector('.font-semibold.text-gray-800').textContent;
            const fee = parseFloat(feeText.replace('₱', '').replace(',', ''));
            document.getElementById('summary-fee').textContent = '₱' + fee.toFixed(2);
            document.getElementById('summary-total').textContent = '₱' + fee.toFixed(2);
        });
    });
</script>
@endpush
