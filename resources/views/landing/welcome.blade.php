<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }} - Premium Auto Repair</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-black text-white">

    {{-- Navigation --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-black/60 backdrop-blur-xl border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">

                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="{{ asset('images/logo.jpg') }}"
                             alt="Auto Service Logo"
                             class="w-10 h-10 lg:w-12 lg:h-12 rounded-full object-cover ring-2 ring-red-600/50 shadow-lg shadow-red-600/10">
                    </div>
                    <div>
                        <h1 class="font-bold text-base lg:text-lg text-white tracking-tight">
                            Precision Auto
                        </h1>
                        <p class="text-[10px] lg:text-xs text-gray-500 tracking-widest uppercase">Elite Garage Services</p>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-8">
                    <a href="#services"
                       class="text-sm font-medium text-gray-400 hover:text-white transition-colors duration-300 relative group">
                        Services
                        <span class="absolute -bottom-1 left-0 w-0 h-[2px] bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="#about"
                       class="text-sm font-medium text-gray-400 hover:text-white transition-colors duration-300 relative group">
                        About
                        <span class="absolute -bottom-1 left-0 w-0 h-[2px] bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="#contact"
                       class="text-sm font-medium text-gray-400 hover:text-white transition-colors duration-300 relative group">
                        Contact
                        <span class="absolute -bottom-1 left-0 w-0 h-[2px] bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-500 transition-all duration-300 shadow-lg shadow-red-600/25 hover:shadow-red-500/40 hover:-translate-y-0.5">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-gray-300 bg-white/5 border border-white/10 rounded-lg hover:bg-white/10 hover:text-white transition-all duration-300 backdrop-blur-sm">
                            Log in
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-500 transition-all duration-300 shadow-lg shadow-red-600/25 hover:shadow-red-500/40 hover:-translate-y-0.5">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative min-h-screen flex items-center overflow-hidden bg-black">
        <div class="absolute inset-0 bg-gradient-to-br from-black via-zinc-900 to-black"></div>

        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-red-900/20 via-transparent to-transparent"></div>

        <div class="absolute top-1/2 -translate-y-1/2 right-0 w-1/2 h-3/4 opacity-15">
            <img src="{{ asset('images/logo.jpg') }}"
                 alt=""
                 class="w-full h-full object-contain object-right">
        </div>

        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-transparent"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 lg:py-48 w-full">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold bg-red-600/10 text-red-500 border border-red-600/20 mb-8 tracking-wider uppercase">
                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                    Now Open — Book Today
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black text-white leading-[1.1] tracking-tight mb-6">
                    Elite Auto<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-red-700">Repair & Service</span>
                </h1>

                <p class="text-base sm:text-lg lg:text-xl text-gray-400 mb-10 max-w-xl leading-relaxed">
                    Precision diagnostics, master craftsmanship, and uncompromising quality.
                    Your vehicle deserves nothing less than the best.
                </p>

                <div class="flex flex-wrap gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="group inline-flex items-center gap-2 px-8 py-4 bg-red-600 text-white font-bold rounded-xl hover:bg-red-500 transition-all duration-300 shadow-2xl shadow-red-600/30 hover:shadow-red-500/50 hover:-translate-y-1">
                            <span>Dashboard</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="group inline-flex items-center gap-2 px-8 py-4 bg-red-600 text-white font-bold rounded-xl hover:bg-red-500 transition-all duration-300 shadow-2xl shadow-red-600/30 hover:shadow-red-500/50 hover:-translate-y-1">
                            <span>Book a Service</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-8 py-4 text-sm font-semibold text-gray-300 bg-white/5 border border-white/10 rounded-xl hover:bg-white/10 hover:text-white transition-all duration-300 backdrop-blur-sm hover:-translate-y-1">
                            Track My Repair
                        </a>
                    @endauth
                </div>

                <div class="flex items-center gap-8 mt-12 pt-8 border-t border-white/5">
                    <div>
                        <p class="text-2xl font-bold text-white">12+</p>
                        <p class="text-xs text-gray-500 mt-1 tracking-wide">Years Experience</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-white">5k+</p>
                        <p class="text-xs text-gray-500 mt-1 tracking-wide">Vehicles Served</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-white">98%</p>
                        <p class="text-xs text-gray-500 mt-1 tracking-wide">Satisfaction</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-black to-transparent"></div>
    </section>

    {{-- Track Request --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-10">
        <div class="bg-zinc-900/90 backdrop-blur-xl rounded-2xl border border-white/5 p-6 lg:p-8 shadow-2xl">
            <div class="flex flex-col lg:flex-row items-center gap-6">
                <div class="flex-1">
                    <h2 class="text-lg font-semibold text-white">
                        Track Your Service
                    </h2>
                    <p class="text-sm text-gray-400">
                        Enter your booking reference to check the status of your vehicle repair.
                    </p>
                </div>

                <form action="{{ route('track.request') }}"
                      method="POST"
                      class="flex w-full lg:w-auto gap-3">
                    @csrf
                    <input type="text"
                           name="code"
                           placeholder="e.g. SRV-2026-001"
                           class="flex-1 lg:w-72 bg-black/50 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:border-red-600 focus:ring-red-600/20 focus:outline-none transition-colors">
                    <button type="submit"
                            class="px-6 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-500 transition-all duration-300 shadow-lg shadow-red-600/20 hover:shadow-red-500/30 whitespace-nowrap">
                        Track
                    </button>
                </form>
            </div>

            @if(session('tracked_request'))
                @php $tracked = session('tracked_request'); @endphp
                <div class="mt-4 p-4 bg-black/40 rounded-xl border border-white/5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-white">
                                {{ $tracked->documentType->name }}
                            </p>
                            <p class="text-xs text-gray-500">
                                Ref: {{ $tracked->reference_code }}
                            </p>
                        </div>
                        @php
                            $badge = match($tracked->status) {
                                'pending' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                'approved' => 'bg-green-500/10 text-green-500 border-green-500/20',
                                'rejected' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                'ready' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                'released' => 'bg-gray-500/10 text-gray-400 border-gray-500/20',
                            };
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badge }}">
                            {{ ucfirst($tracked->status) }}
                        </span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mt-4 p-4 bg-red-900/20 border border-red-600/20 rounded-xl">
                    <p class="text-sm text-red-400">
                        {{ session('error') }}
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- Services --}}
    <section id="services" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center mb-16">
            <span class="text-xs font-semibold text-red-500 tracking-[0.2em] uppercase">What We Offer</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-white mt-4">Premium Auto Services</h2>
            <p class="text-gray-400 mt-3 max-w-lg mx-auto">From routine maintenance to major repairs, we handle it all with precision and care.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['Engine Diagnostics', 'Advanced computer diagnostics to identify issues with precision and speed.', 'M16.5 12a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM12 2v2m0 16v2m-8.5-8.5H2m20 0h-2'],
                ['Brake & Suspension', 'Complete brake inspection, rotor resurfacing, and suspension system service.', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['Oil & Filter Change', 'High-performance synthetic oil changes with premium filter replacement.', 'M13 10V3L4 14h7v7l9-11h-7z'],
                ['Transmission Service', 'Full transmission flush, filter replacement, and performance optimization.', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['AC & Cooling System', 'Air conditioning recharge, radiator flush, and cooling system diagnostics.', 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z'],
                ['Performance Tuning', 'ECU remapping, exhaust upgrades, and engine performance optimization.', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z']
            ] as $service)
                <div class="group bg-zinc-900/50 border border-white/5 rounded-xl p-6 hover:bg-zinc-800/50 hover:border-red-600/30 transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 bg-red-600/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-red-600/20 transition-colors">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $service[2] }}"/></svg>
                    </div>
                    <h3 class="font-semibold text-white mb-2">{{ $service[0] }}</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">{{ $service[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Footer --}}
    <footer id="contact" class="border-t border-white/5 bg-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-3 gap-10">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('images/logo.jpg') }}"
                             alt="Auto Service Logo"
                             class="w-12 h-12 rounded-full object-cover ring-2 ring-red-600/50">
                        <div>
                            <h3 class="font-bold text-white">Precision Auto</h3>
                            <p class="text-[10px] text-gray-500 tracking-widest uppercase">Elite Garage Services</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Precision diagnostics, master craftsmanship, and uncompromising quality since 2014.
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold text-white mb-4">Quick Links</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#services" class="text-gray-500 hover:text-white transition-colors">Services</a></li>
                        <li><a href="#about" class="text-gray-500 hover:text-white transition-colors">About</a></li>
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-white transition-colors">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-gray-500 hover:text-white transition-colors">Login</a></li>
                            <li><a href="{{ route('register') }}" class="text-gray-500 hover:text-white transition-colors">Register</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold text-white mb-4">Get in Touch</h3>
                    <ul class="space-y-2.5 text-sm text-gray-500">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            (02) 8888-7777
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            hello@precisionauto.com
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            123 Service Road, Manila
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/5 mt-10 pt-8 text-center text-xs text-gray-600">
                <p>&copy; {{ date('Y') }} Precision Auto. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>