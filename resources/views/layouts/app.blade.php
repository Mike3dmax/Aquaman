<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'BarangayConnect') }} - @yield('title', 'Dashboard')</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak] { display: none !important; }</style>
    </head>
    <body class="font-sans antialiased bg-gray-100 text-gray-800">
        <div class="min-h-screen flex">
            @auth
                @if(userIsAdmin(auth()->user()))
                    @include('layouts.admin-sidebar')
                @else
                    @include('layouts.resident-sidebar')
                @endif
            @endauth

            <div class="flex-1 flex flex-col">
                @auth
                    @include('layouts.navigation')
                @endauth

                <main class="flex-1 p-4 sm:p-6 lg:p-8" x-data="flash">
                    <template x-teleport="body">
                        <div x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-2 opacity-0" class="fixed top-4 right-4 z-[100] max-w-sm w-full">
                            <div :class="type === 'success' ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700'" class="p-4 border-l-4 rounded-r-lg shadow-lg flex items-start gap-3">
                                <template x-if="type === 'success'">
                                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </template>
                                <template x-if="type === 'error'">
                                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </template>
                                <p class="text-sm font-medium flex-1" x-text="message"></p>
                                <button @click="dismiss()" class="shrink-0 opacity-60 hover:opacity-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                    @if(session('success'))
                        <script>window.dispatchEvent(new CustomEvent('flash', {detail:{type:'success',message:{{ Js::from(session('success')) }}}}));</script>
                    @endif
                    @if(session('error'))
                        <script>window.dispatchEvent(new CustomEvent('flash', {detail:{type:'error',message:{{ Js::from(session('error')) }}}}));</script>
                    @endif
                    @yield('content')
                </main>

                @auth
                    <footer class="border-t border-gray-200 bg-white px-6 py-3">
                        <p class="text-center text-xs text-gray-500">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                    </footer>
                @endauth
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
