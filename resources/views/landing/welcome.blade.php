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
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary-800 rounded-xl flex items-center justify-center font-bold text-white text-lg">B</div>
                    <span class="font-bold text-lg text-gray-800">{{ config('app.name') }}</span>
                </div>
                <div class="hidden md:flex items-center gap-8">
                    <a href="#services" class="text-sm font-medium text-gray-600 hover:text-primary-800 transition-colors">Services</a>
                    <a href="#announcements" class="text-sm font-medium text-gray-600 hover:text-primary-800 transition-colors">Announcements</a>
                    <a href="#contact" class="text-sm font-medium text-gray-600 hover:text-primary-800 transition-colors">Contact</a>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Log in</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wMyI+PHBhdGggZD0iTTM2IDM0djItSDI0di0yaDEyek0zNiAyNHYySDI0di0yaDEyeiIvPjwvZz48L2c+PC9zdmc+')] opacity-40"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 relative">
            <div class="max-w-3xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-500/20 text-amber-300 mb-6">Your Digital Barangay Portal</span>
                <h1 class="text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-6">Fast, Transparent Document<br>Request Management</h1>
                <p class="text-lg lg:text-xl text-primary-200 mb-8 max-w-2xl">Skip the lines. Request barangay documents online, track progress in real-time, and receive notifications when your documents are ready.</p>
                <div class="flex flex-wrap gap-4">
                    @auth
                        <a href="{{ route('resident.requests.create') }}" class="inline-flex items-center px-6 py-3 bg-amber-500 text-primary-900 font-semibold rounded-lg hover:bg-amber-400 transition-colors shadow-lg shadow-amber-500/25">Request a Document</a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 bg-amber-500 text-primary-900 font-semibold rounded-lg hover:bg-amber-400 transition-colors shadow-lg shadow-amber-500/25">Get Started</a>
                        <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-white/10 text-white font-medium rounded-lg hover:bg-white/20 transition-colors backdrop-blur-sm">I already have an account</a>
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
                    <h2 class="text-lg font-semibold text-gray-800">Track Your Request</h2>
                    <p class="text-sm text-gray-500">Enter your reference code to check the status of your document request.</p>
                </div>
                <form action="{{ route('track.request') }}" method="POST" class="flex w-full lg:w-auto gap-3">
                    @csrf
                    <input type="text" name="code" placeholder="e.g. BRG-2026-A1B2C" class="flex-1 lg:w-72 rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500" required>
                    <button type="submit" class="px-6 py-2.5 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors whitespace-nowrap">Track</button>
                </form>
            </div>
            @if(session('tracked_request'))
                @php $tracked = session('tracked_request'); @endphp
                <div class="mt-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $tracked->documentType->name }}</p>
                            <p class="text-xs text-gray-500">Ref: {{ $tracked->reference_code }}</p>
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
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ ucfirst($tracked->status) }}</span>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Services --}}
    <section id="services" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-12">
            <span class="text-xs font-semibold text-primary-800 uppercase tracking-wider">Available Documents</span>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">Barangay Services</h2>
            <p class="text-gray-500 mt-2 max-w-xl mx-auto">Select from our range of document services available for online request.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($documentTypes as $doc)
                <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg hover:border-primary-200 transition-all group">
                    <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-primary-800 transition-colors">
                        <svg class="w-6 h-6 text-primary-800 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">{{ $doc->name }}</h3>
                    <p class="text-sm text-gray-500 mb-4">{{ $doc->description ?? 'No description available.' }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-800">₱{{ number_format($doc->fee, 2) }}</span>
                        @auth
                            <a href="{{ route('resident.requests.create') }}" class="text-sm font-medium text-primary-800 hover:text-primary-700">Request &rarr;</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-primary-800 hover:text-primary-700">Login to request &rarr;</a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">No services available at the moment.</div>
            @endforelse
        </div>
    </section>

    {{-- Announcements --}}
    @if($announcements->isNotEmpty())
    <section id="announcements" class="bg-white py-20 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-xs font-semibold text-primary-800 uppercase tracking-wider">Barangay News</span>
                <h2 class="text-3xl font-bold text-gray-800 mt-2">Latest Announcements</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($announcements as $announcement)
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <p class="text-xs text-gray-500 mb-2">{{ $announcement->published_at->format('F d, Y') }}</p>
                        <h3 class="font-semibold text-gray-800 mb-2">{{ $announcement->title }}</h3>
                        <p class="text-sm text-gray-600">{{ Str::limit($announcement->body, 120) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- How it works --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-12">
            <span class="text-xs font-semibold text-primary-800 uppercase tracking-wider">Simple Process</span>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">How It Works</h2>
        </div>
        <div class="grid md:grid-cols-4 gap-8">
            @php $steps = [['1', 'Create Account', 'Register and verify your resident account.'], ['2', 'Submit Request', 'Fill out the document request form.'], ['3', 'Wait for Approval', 'Barangay officials review your request.'], ['4', 'Pick Up Document', 'Get notified when your document is ready.']]; @endphp
            @foreach($steps as $i => $step)
                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-800">{{ $step[0] }}</span>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-1">{{ $step[1] }}</h3>
                    <p class="text-sm text-gray-500">{{ $step[2] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Contact / Footer --}}
    <footer id="contact" class="bg-gray-900 text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center font-bold text-gray-900 text-lg">B</div>
                        <span class="font-bold text-lg text-white">{{ config('app.name') }}</span>
                    </div>
                    <p class="text-sm">Your one-stop digital portal for barangay document requests and services.</p>
                </div>
                <div>
                    <h3 class="font-semibold text-white mb-4">Quick Links</h3>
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
                <div>
                    <h3 class="font-semibold text-white mb-4">Contact Us</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg> (02) 1234-5678</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg> barangay@example.com</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg> Barangay Hall, Main Street</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-xs">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
