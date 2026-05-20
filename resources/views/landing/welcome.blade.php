<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }} - Barangay Document Management System</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-800">

    {{-- Navigation --}}
    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200/60 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">

                {{-- Logo --}}
                <div class="flex items-center gap-3">

                    <img 
                        src="{{ asset('images/barangay-logo.jpg') }}"
                        alt="Barangay Logo"
                        class="w-14 h-14 rounded-full object-cover border-2 border-primary-700 shadow-md"
                    >

                    <div>
                        <h1 class="font-bold text-lg text-gray-800 leading-tight">
                            Barangay Poblacion
                        </h1>

                        <p class="text-xs text-gray-500 leading-none">
                            Lupon, Davao Oriental
                        </p>
                    </div>
                </div>

                {{-- Menu --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="#services" class="text-sm font-medium text-gray-600 hover:text-primary-800 transition-colors">
                        Services
                    </a>

                    <a href="#announcements" class="text-sm font-medium text-gray-600 hover:text-primary-800 transition-colors">
                        Announcements
                    </a>

                    <a href="#contact" class="text-sm font-medium text-gray-600 hover:text-primary-800 transition-colors">
                        Contact
                    </a>
                </div>

                {{-- Auth Buttons --}}
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Log in
                        </a>

                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
            <div class="max-w-3xl mx-auto text-center">

                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-500/20 text-amber-300 mb-6">
                    Your Digital Barangay Portal
                </span>

                <h1 class="text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-6">
                    Fast, Transparent Document<br>
                    Request Management
                </h1>

                <p class="text-lg lg:text-xl text-primary-200 mb-8 max-w-2xl mx-auto">
                    Skip the lines. Request barangay documents online, track progress in real-time,
                    and receive notifications when your documents are ready.
                </p>

                <div class="flex flex-wrap gap-4 justify-center">
                    @auth
                        <a href="{{ route('resident.requests.create') }}"
                           class="inline-flex items-center px-6 py-3 bg-amber-500 text-primary-900 font-semibold rounded-lg hover:bg-amber-400 transition-colors shadow-lg shadow-amber-500/25">
                            Request a Document
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-6 py-3 bg-amber-500 text-primary-900 font-semibold rounded-lg hover:bg-amber-400 transition-colors shadow-lg shadow-amber-500/25">
                            Get Started
                        </a>

                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-6 py-3 bg-white/10 text-white font-medium rounded-lg hover:bg-white/20 transition-colors backdrop-blur-sm">
                            I already have an account
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-gray-50 to-transparent"></div>
    </section>

    {{-- Track Request --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 lg:p-8">

            <div class="flex flex-col lg:flex-row items-center gap-6">

                <div class="flex-1">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Track Your Request
                    </h2>

                    <p class="text-sm text-gray-500">
                        Enter your reference code to check the status of your document request.
                    </p>
                </div>

                <form action="{{ route('track.request') }}" method="POST" class="flex w-full lg:w-auto gap-3">
                    @csrf

                    <input type="text"
                           name="code"
                           placeholder="e.g. BRG-2026-A1B2C"
                           class="flex-1 lg:w-72 rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500"
                           required>

                    <button type="submit"
                            class="px-6 py-2.5 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors whitespace-nowrap">
                        Track
                    </button>
                </form>
            </div>

            @if(session('tracked_request'))
                @php $tracked = session('tracked_request'); @endphp

                <div class="mt-4 p-4 bg-gray-50 rounded-xl border border-gray-200">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm font-medium text-gray-800">
                                {{ $tracked->documentType->name }}
                            </p>

                            <p class="text-xs text-gray-500">
                                Ref: {{ $tracked->reference_code }}
                            </p>
                        </div>

                        @php
                            $badge = match($tracked->status) {
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'approved' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                                'ready' => 'bg-blue-100 text-blue-800',
                                'released' => 'bg-gray-100 text-gray-800',
                            };
                        @endphp

                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">
                            {{ ucfirst($tracked->status) }}
                        </span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <p class="text-sm text-red-700">
                        {{ session('error') }}
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- Services --}}
    <section id="services" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-12">
            <span class="text-xs font-semibold text-primary-800 uppercase tracking-wider">Our Services</span>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">Available Documents</h2>
            <p class="text-gray-500 mt-2 max-w-xl mx-auto">Select from a wide range of barangay documents and request them online.</p>
        </div>

        @php
            $categories = [
                'Residency & Identity',
                'Indigency & Financial Assistance',
                'Business & Livelihood',
                'Civil Registry & Social Services',
                'Property & Utilities',
                'Judicial & Dispute',
            ];
            $categoryIcons = [
                'Residency & Identity' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'Indigency & Financial Assistance' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
                'Business & Livelihood' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                'Civil Registry & Social Services' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                'Property & Utilities' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                'Judicial & Dispute' => 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3',
            ];
        @endphp

        <div class="grid lg:grid-cols-2 gap-6">
            @foreach($categories as $category)
                @php
                    $docs = $documentTypes->filter(fn($d) => $d->category === $category);
                @endphp
                @if($docs->count())
                    <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-lg bg-primary-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $categoryIcons[$category] }}" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-800">{{ $category }}</h3>
                        </div>
                        <ul class="space-y-2">
                            @foreach($docs as $doc)
                                <li class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">{{ $doc->name }}</span>
                                    <span class="font-medium {{ $doc->fee > 0 ? 'text-gray-800' : 'text-green-600' }}">
                                        {{ $doc->fee > 0 ? '₱' . number_format($doc->fee, 2) : 'Free' }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="text-center mt-10">
            @auth
                <a href="{{ route('resident.requests.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-primary-800 text-white font-medium rounded-lg hover:bg-primary-900 transition-colors">
                    Request a Document Now
                </a>
            @else
                <a href="{{ route('register') }}"
                   class="inline-flex items-center px-6 py-3 bg-primary-800 text-white font-medium rounded-lg hover:bg-primary-900 transition-colors">
                    Get Started — It's Free
                </a>
            @endauth
        </div>
    </section>

    {{-- Announcements --}}
    @if($announcements->count())
    <section id="announcements" class="bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center mb-12">
                <span class="text-xs font-semibold text-primary-800 uppercase tracking-wider">Barangay News</span>
                <h2 class="text-3xl font-bold text-gray-800 mt-2">Latest Announcements</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($announcements as $announcement)
                    <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
                        <p class="text-xs text-gray-500 mb-2">{{ \Carbon\Carbon::parse($announcement->published_at)->format('F d, Y') }}</p>
                        <h3 class="font-semibold text-gray-800 mb-2">{{ $announcement->title }}</h3>
                        <p class="text-sm text-gray-600">{{ Str::limit($announcement->body, 120) }}</p>
                    </div>
                @endforeach
            </div>
            @auth
                @if(userIsAdmin(Auth::user()))
                    <div class="text-center mt-8">
                        <a href="{{ route('admin.announcements') }}"
                           class="text-sm text-primary-800 hover:text-primary-900 font-medium transition-colors">
                            Manage Announcements &rarr;
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </section>
    @endif

    {{-- Footer --}}
    <footer id="contact" class="bg-gray-900 text-gray-400">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <div class="grid md:grid-cols-3 gap-8">

                {{-- Logo Footer --}}
                <div>

                    <div class="flex items-center gap-3 mb-4">

                        <img 
                            src="{{ asset('images/barangay-logo.jpg') }}"
                            alt="Barangay Logo"
                            class="w-14 h-14 rounded-full border-2 border-amber-400 shadow-lg"
                        >

                        <div>
                            <h1 class="font-bold text-lg text-white leading-tight">
                                Barangay Poblacion
                            </h1>

                            <p class="text-xs text-gray-400 leading-none">
                                Lupon, Davao Oriental
                            </p>
                        </div>
                    </div>

                    <p class="text-sm">
                        Your one-stop digital portal for barangay document requests and services.
                    </p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="font-semibold text-white mb-4">
                        Quick Links
                    </h3>

                    <ul class="space-y-2 text-sm">
                        <li><a href="#services" class="hover:text-white transition-colors">Services</a></li>
                        <li><a href="#announcements" class="hover:text-white transition-colors">Announcements</a></li>

                        @auth
                            <li><a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Login</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Register</a></li>
                        @endauth
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h3 class="font-semibold text-white mb-4">
                        Contact Us
                    </h3>

                    <ul class="space-y-2 text-sm">

                        <li>
                            📞 (02) 1234-5678
                        </li>

                        <li>
                            ✉ barangay@example.com
                        </li>

                        <li>
                            📍 Barangay Hall, Main Street
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-xs">
                <p>
                    &copy; {{ date('Y') }} Barangay Poblacion. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>