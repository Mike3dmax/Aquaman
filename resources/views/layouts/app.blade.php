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
                @if(auth()->user()->isAdmin())
                    @include('layouts.admin-sidebar')
                @else
                    @include('layouts.resident-sidebar')
                @endif
            @endauth

            <div class="flex-1 flex flex-col">
                @auth
                    @include('layouts.navigation')
                @endauth

                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg" role="alert">
                            <p class="text-sm font-medium">{{ session('success') }}</p>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg" role="alert">
                            <p class="text-sm font-medium">{{ session('error') }}</p>
                        </div>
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
