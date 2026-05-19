@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
    <div class="max-w-5xl mx-auto" x-data="{
        showCreate: false,
        showView: false,
        showEdit: false,
        viewData: {},
        editData: {},
        viewAnnouncement(data) {
            this.viewData = data;
            this.showView = true;
        },
        editAnnouncement(data) {
            this.editData = { ...data };
            this.showEdit = true;
        }
    }">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Announcements</h1>
                <p class="text-gray-500 text-sm mt-1">Manage barangay announcements and news.</p>
            </div>
            <button @click="showCreate = true" class="inline-flex items-center px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                New Announcement
            </button>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="divide-y divide-gray-100">
                @forelse($announcements as $announcement)
                    <div class="px-6 py-4 flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-800">{{ $announcement->title }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($announcement->body, 200) }}</p>
                            <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                                <span>{{ \Carbon\Carbon::parse($announcement->created_at)->format('M d, Y h:i A') }}</span>
                                @if($announcement->published_at)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Published</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Draft</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" @click="viewAnnouncement({{ json_encode([
                                'id' => $announcement->id,
                                'title' => $announcement->title,
                                'body' => $announcement->body,
                                'published_at' => $announcement->published_at ? \Carbon\Carbon::parse($announcement->published_at)->format('M d, Y h:i A') : null,
                                'created_at' => \Carbon\Carbon::parse($announcement->created_at)->format('M d, Y h:i A'),
                                'is_published' => $announcement->published_at ? true : false,
                            ]) }})" class="p-2 text-gray-500 hover:text-primary-800 hover:bg-primary-50 rounded-lg transition-colors" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                            <button type="button" @click="editAnnouncement({{ json_encode([
                                'id' => $announcement->id,
                                'title' => $announcement->title,
                                'body' => $announcement->body,
                                'is_published' => $announcement->published_at ? true : false,
                            ]) }})" class="p-2 text-gray-500 hover:text-amber-700 hover:bg-amber-50 rounded-lg transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button type="button" onclick="if(confirm('Delete this announcement?')) document.getElementById('delete-announcement-{{ $announcement->id }}').submit()" class="p-2 text-gray-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                            <form id="delete-announcement-{{ $announcement->id }}" action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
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
        <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
            <div @click="showCreate = false" class="fixed inset-0 bg-black/50"></div>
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
                        <button type="button" @click="showCreate = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900">Create</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- View Modal --}}
        <div x-show="showView" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
            <div @click="showView = false" class="fixed inset-0 bg-black/50"></div>
            <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full mx-4 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-800" x-text="viewData.title"></h2>
                    <button @click="showView = false" class="p-1 text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="flex items-center gap-2 mb-4 text-xs text-gray-500">
                    <span x-text="viewData.created_at"></span>
                    <template x-if="viewData.is_published">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Published</span>
                    </template>
                    <template x-if="!viewData.is_published">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Draft</span>
                    </template>
                </div>
                <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap" x-text="viewData.body"></div>
                <div class="flex justify-end mt-6">
                    <button @click="showView = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Close</button>
                </div>
            </div>
        </div>

        {{-- Edit Modal --}}
        <div x-show="showEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
            <div @click="showEdit = false" class="fixed inset-0 bg-black/50"></div>
            <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full mx-4 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Edit Announcement</h2>
                <form method="POST" x-bind:action="`/admin/announcements/${editData.id}`" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="edit-title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" id="edit-title" name="title" x-model="editData.title" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" required>
                    </div>
                    <div>
                        <label for="edit-body" class="block text-sm font-medium text-gray-700 mb-1">Body</label>
                        <textarea id="edit-body" name="body" rows="4" x-model="editData.body" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" required></textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="edit-publish" name="publish" value="1" x-model="editData.is_published" class="rounded border-gray-300 text-primary-800 focus:ring-primary-500">
                        <label for="edit-publish" class="text-sm text-gray-700">Publish immediately</label>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="showEdit = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection