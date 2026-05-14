<nav class="bg-white border-b border-gray-200 lg:border-0">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            {{-- Mobile menu button --}}
            <button x-data @click="$refs.mobileSidebar.classList.toggle('hidden')" class="lg:hidden p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            {{-- Page title (mobile) --}}
            <div class="flex items-center gap-3 lg:hidden">
                <div class="w-8 h-8 bg-primary-800 rounded-lg flex items-center justify-center font-bold text-white text-sm">B</div>
                <span class="font-semibold text-sm text-gray-800">{{ config('app.name') }}</span>
            </div>

            {{-- Right side --}}
            <div class="flex items-center gap-4">
                @auth
                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center text-primary-800 font-semibold text-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    {{-- Mobile sidebar --}}
    <div x-ref="mobileSidebar" class="hidden fixed inset-0 z-50 lg:hidden">
        <div x-data @click="$refs.mobileSidebar.classList.add('hidden')" class="fixed inset-0 bg-black/50"></div>
        <div class="fixed inset-y-0 left-0 w-64 bg-primary-900 text-white overflow-y-auto">
            <div class="p-6 border-b border-primary-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center font-bold text-primary-900 text-lg">B</div>
                        <div>
                            <h1 class="font-bold text-sm">{{ config('app.name') }}</h1>
                            <p class="text-xs text-primary-300">{{ auth()->user()->isAdmin() ? 'Admin Panel' : 'Resident Portal' }}</p>
                        </div>
                    </div>
                    <button x-data @click="$refs.mobileSidebar.classList.add('hidden')" class="text-primary-300 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
            <nav class="p-4 space-y-1">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white">Dashboard</a>
                        <a href="{{ route('admin.requests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white">Requests</a>
                        <a href="{{ route('admin.residents') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white">Residents</a>
                        <a href="{{ route('admin.announcements') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white">Announcements</a>
                        <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white">Settings</a>
                    @else
                        <a href="{{ route('resident.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white">Dashboard</a>
                        <a href="{{ route('resident.requests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white">My Requests</a>
                        <a href="{{ route('resident.requests.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white">New Request</a>
                    @endif
                @endauth
            </nav>
            <div class="p-4 border-t border-primary-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white w-full">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
