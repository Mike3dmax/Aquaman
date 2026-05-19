@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Command Center</h1>
            <p class="text-gray-500 text-sm mt-1">Real-time overview of document processing and collections.</p>
        </div>

        {{-- Stats Row --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Today</span>
                    <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_requests_today'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Requests submitted today</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Pending</span>
                    <span class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-amber-600">{{ $stats['pending_approvals'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Awaiting review</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-green-600 uppercase tracking-wider">To Pay</span>
                    <span class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-orange-600">{{ $stats['pending_payments'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Approved, awaiting payment</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-primary-800 uppercase tracking-wider">Residents</span>
                    <span class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-primary-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_residents'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Registered residents</p>
            </div>
        </div>

        {{-- Revenue Row --}}
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-gradient-to-br from-green-50 to-green-100/50 rounded-xl border border-green-200 p-5">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs font-semibold text-green-700 uppercase tracking-wider">Revenue Today</span>
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <p class="text-2xl font-bold text-green-800">₱{{ number_format($stats['revenue_today'], 2) }}</p>
                <p class="text-xs text-green-600 mt-1">Collections today</p>
            </div>
            <div class="bg-gradient-to-br from-primary-50 to-primary-100/50 rounded-xl border border-primary-200 p-5">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs font-semibold text-primary-700 uppercase tracking-wider">Revenue This Month</span>
                    <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <p class="text-2xl font-bold text-primary-800">₱{{ number_format($stats['revenue_this_month'], 2) }}</p>
                <p class="text-xs text-primary-600 mt-1">{{ now()->format('F Y') }} total</p>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Chart + Queue Priority --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 mb-4">Requests by Document Type</h2>
                    <canvas id="requestsChart" height="200"></canvas>
                </div>

                {{-- Queue Priority --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold text-gray-800">Processing Queue</h2>
                        <a href="{{ route('admin.requests.index', ['status' => 'pending']) }}" class="text-sm font-medium text-primary-800 hover:text-primary-700">View All</a>
                    </div>
                    <div class="space-y-2">
                        @forelse($recentRequests->where('status', 'pending')->take(5) as $req)
                            <a href="{{ route('admin.requests.show', $req->id) }}" class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors border border-gray-100">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-xs font-semibold text-amber-800 shrink-0">{{ substr($req->user_name, 0, 1) }}</div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-gray-800 truncate">{{ $req->user_name }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ $req->document_type_name }} · {{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-mono text-gray-400 ml-2 shrink-0">{{ $req->reference_code }}</span>
                            </a>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-4">No pending requests. All caught up!</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Recent Activity --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Recent Activity</h2>
                <div class="space-y-3">
                    @forelse($recentRequests as $req)
                        <div class="flex items-start gap-3 pb-3 border-b border-gray-100 last:border-0">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs font-semibold text-gray-600 shrink-0">{{ substr($req->user_name, 0, 1) }}</div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-gray-800 truncate">{{ $req->user_name }}</p>
                                <p class="text-xs text-gray-500">{{ $req->document_type_name }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</p>
                            </div>
                            @php
                                $badge = match($req->status) {
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'approved' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'ready' => 'bg-blue-100 text-blue-800',
                                    'released' => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }} shrink-0">{{ ucfirst($req->status) }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">No recent activity.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('requestsChart').getContext('2d');
    const labels = {!! $requestsByType->pluck('document_type_name')->toJson() !!};
    const data = {!! $requestsByType->pluck('total')->toJson() !!};

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Requests',
                data: data,
                backgroundColor: '#1e40af',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
