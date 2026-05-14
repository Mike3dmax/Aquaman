@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>
            <p class="text-gray-500 text-sm mt-1">Overview of barangay document request activity.</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Today</span>
                    <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_requests_today'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Requests today</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Pending</span>
                    <span class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-amber-600">{{ $stats['pending_approvals'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Needs review</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-green-600 uppercase tracking-wider">Completed</span>
                    <span class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-green-600">{{ $stats['completed_this_week'] }}</p>
                <p class="text-xs text-gray-500 mt-1">This week</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-primary-800 uppercase tracking-wider">Residents</span>
                    <span class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-primary-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_residents'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Registered</p>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6 mb-8">
            {{-- Chart --}}
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Requests by Document Type</h2>
                <canvas id="requestsChart" height="200"></canvas>
            </div>

            {{-- Recent Activity --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Recent Activity</h2>
                <div class="space-y-3">
                    @forelse($recentRequests as $req)
                        <div class="flex items-start gap-3 pb-3 border-b border-gray-100 last:border-0">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs font-semibold text-gray-600 shrink-0">{{ substr($req->user->name, 0, 1) }}</div>
                            <div class="min-w-0">
                                <p class="text-sm text-gray-800 truncate">{{ $req->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $req->documentType->name }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $req->created_at->diffForHumans() }}</p>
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
    const labels = {!! $requestsByType->pluck('documentType.name')->toJson() !!};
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
