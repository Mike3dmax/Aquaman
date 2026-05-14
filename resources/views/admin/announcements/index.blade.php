@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Announcements</h1>
                <p class="text-gray-500 text-sm mt-1">Manage barangay announcements and news.</p>
            </div>
            <button x-data @click="$refs.createModal.classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                New Announcement
            </button>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="divide-y divide-gray-100">
                @forelse($announcements as $announcement)
                    <div class="px-6 py-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $announcement->title }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($announcement->body, 200) }}</p>
                                <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                                    <span>{{ $announcement->created_at->format('M d, Y h:i A') }}</span>
                                    @if($announcement->published_at)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Published</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Draft</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-12 text-center text-gray-500">
                        <p>No announcements yet.</p>
                    </div>
                @endforelse
            </div>
            @if($announcements->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>

        {{-- Create Modal --}}
        <div x-ref="createModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
            <div x-data @click="$refs.createModal.classList.add('hidden')" class="fixed inset-0 bg-black/50"></div>
            <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full mx-4 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">New Announcement</h2>
                <form action="{{ route('admin.announcements.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" id="title" name="title" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" required>
                    </div>
                    <div>
                        <label for="body" class="block text-sm font-medium text-gray-700 mb-1">Body</label>
                        <textarea id="body" name="body" rows="4" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" required></textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="publish" name="publish" value="1" class="rounded border-gray-300 text-primary-800 focus:ring-primary-500">
                        <label for="publish" class="text-sm text-gray-700">Publish immediately</label>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" x-data @click="$refs.createModal.classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
