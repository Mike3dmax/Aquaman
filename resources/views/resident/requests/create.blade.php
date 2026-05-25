@extends('layouts.app')

@section('title', 'New Request')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Request a Document</h1>
            <p class="text-gray-500 text-sm mt-1">Select the document you need and provide the required details. Our team will review your request shortly.</p>
        </div>

        <form action="{{ route('resident.requests.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ selected: null, fee: 0, docName: '' }">
            @csrf

            {{-- Document Selection --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-primary-100 text-primary-800 flex items-center justify-center text-xs font-bold">1</span>
                    Select Document Type
                </h2>

                <div class="space-y-6">
                    @foreach($groupedTypes as $category => $types)
                        <div>
                            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">{{ $category }}</h3>
                            <div class="grid gap-2">
                                @foreach($types as $doc)
                                    <label class="relative block cursor-pointer" @click="selected = {{ $doc->id }}; fee = {{ $doc->fee }}; docName = '{{ $doc->name }}'">
                                        <input type="radio" name="document_type_id" value="{{ $doc->id }}" class="sr-only" x-model.number="selected">
                                        <div :class="selected === {{ $doc->id }} ? 'border-primary-800 bg-primary-50 ring-2 ring-primary-200' : 'border-gray-200 hover:border-primary-300 hover:bg-gray-50'" class="p-3 border-2 rounded-xl transition-all">
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex items-center gap-2">
                                                        <p class="font-medium text-gray-800 text-sm" :class="selected === {{ $doc->id }} && 'text-primary-800'">{{ $doc->name }}</p>
                                                        @if($doc->fee === 0.0)
                                                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium shrink-0">Free</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="text-right ml-3 shrink-0">
                                                    <p class="font-semibold text-gray-800 text-sm" :class="selected === {{ $doc->id }} && 'text-primary-800'">₱{{ number_format($doc->fee, 2) }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('document_type_id')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Purpose --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-primary-100 text-primary-800 flex items-center justify-center text-xs font-bold">2</span>
                    State Your Purpose
                </h2>

                <div>
                    <label for="purpose" class="block text-sm font-medium text-gray-700 mb-1">Purpose of Request</label>
                    <textarea id="purpose" name="purpose" rows="3" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" placeholder="e.g., For employment requirement, For school enrollment, For financial assistance application..." required>{{ old('purpose') }}</textarea>
                    @error('purpose')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Supporting Documents --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4" x-data="{ files: [] }">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-primary-100 text-primary-800 flex items-center justify-center text-xs font-bold">3</span>
                    Upload Supporting Documents
                    <span class="text-xs text-gray-400 font-normal ml-1">(Optional)</span>
                </h2>

                <div>
                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-primary-400 hover:bg-primary-50/30 transition-colors"
                           @dragover.prevent="$el.classList.add('border-primary-400', 'bg-primary-50/50')"
                           @dragleave.prevent="$el.classList.remove('border-primary-400', 'bg-primary-50/50')"
                           @drop.prevent="$el.classList.remove('border-primary-400', 'bg-primary-50/50'); files = Array.from($event.dataTransfer.files).concat(files)">
                        <div class="flex flex-col items-center py-4">
                            <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <p class="text-sm text-gray-500"><span class="font-medium text-primary-800">Click to upload</span> or drag and drop</p>
                            <p class="text-xs text-gray-400 mt-1">PDF, JPG, or PNG (Max 5MB each)</p>
                        </div>
                        <input type="file" id="supporting_documents" name="supporting_documents[]" multiple class="hidden"
                               accept=".jpg,.jpeg,.png,.pdf"
                               @change="files = Array.from($event.target.files)">
                    </label>
                    @error('supporting_documents.*')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <template x-if="files.length > 0">
                        <ul class="mt-3 space-y-1">
                            <template x-for="(file, i) in files" :key="i">
                                <li class="flex items-center justify-between text-sm text-gray-600 bg-gray-50 px-3 py-2 rounded-lg">
                                    <div class="flex items-center gap-2 truncate">
                                        <svg class="w-4 h-4 text-primary-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span class="truncate" x-text="file.name"></span>
                                        <span class="text-xs text-gray-400" x-text="(file.size / 1024).toFixed(1) + ' KB'"></span>
                                    </div>
                                    <button type="button" @click="files.splice(i, 1)" class="text-red-500 hover:text-red-700 ml-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </li>
                            </template>
                        </ul>
                    </template>
                </div>
            </div>

            {{-- Summary --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 pb-2 border-b border-gray-100 mb-4">Summary</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Document</span>
                        <span class="font-medium text-gray-800" x-text="selected ? docName : 'Not selected'">Not selected</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Document Fee</span>
                        <span class="font-medium text-gray-800" x-text="'₱' + fee.toFixed(2)">₱0.00</span>
                    </div>
                    <template x-if="fee > 0">
                        <div class="flex justify-between text-gray-600">
                            <span>Payment Method</span>
                            <span class="font-medium text-amber-700">Cash (Over-the-Counter)</span>
                        </div>
                    </template>
                    <template x-if="fee === 0">
                        <div class="flex justify-between text-gray-600">
                            <span>Payment</span>
                            <span class="font-medium text-green-600">Free</span>
                        </div>
                    </template>
                    <div class="border-t border-gray-100 pt-2 flex justify-between font-semibold text-gray-800">
                        <span>Total</span>
                        <span x-text="'₱' + fee.toFixed(2)">₱0.00</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 justify-end">
                <a href="{{ route('resident.requests.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Submit Request
                </button>
            </div>
        </form>
    </div>
@endsection
