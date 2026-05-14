<aside class="hidden lg:flex lg:flex-col w-64 bg-white border-r border-gray-200">
    <div class="p-6 border-b border-gray-200">
        <a href="{{ route('resident.dashboard') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-800 rounded-lg flex items-center justify-center font-bold text-white text-lg">B</div>
            <div>
                <h1 class="font-bold text-sm text-gray-800">{{ config('app.name') }}</h1>
                <p class="text-xs text-gray-500">Resident Portal</p>
            </div>
        </a>
    </div>

    <nav class="flex-1 p-4 space-y-1">
        <a href="{{ route('resident.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm {{ request()->routeIs('resident.dashboard') ? 'bg-primary-50 text-primary-800 font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }} transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            Dashboard
        </a>

        <a href="{{ route('resident.requests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm {{ request()->routeIs('resident.requests.*') ? 'bg-primary-50 text-primary-800 font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }} transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            My Requests
        </a>

        <a href="{{ route('resident.requests.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm {{ request()->routeIs('resident.requests.create') ? 'bg-primary-50 text-primary-800 font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }} transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            New Request
        </a>
    </nav>

    <div class="p-4 border-t border-gray-200">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-800 w-full transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Logout
            </button>
        </form>
    </div>
</aside>
