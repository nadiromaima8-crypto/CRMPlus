@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
<div class="space-y-4" data-charts>
    <div class="page-header">
        <h1>{{ __('Dashboard') }}</h1>
        <p>{{ __("Welcome back! Here's an overview of your CRM.") }}</p>
    </div>

    <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-4">
        @php
            $currency = auth()->user()->currency;
            $cards = [
                ['Total Clients', $stats['clients'], '+12%', 'up', 'bg-blue-500'],
                ['Active Leads', $stats['active_leads'], '+8%', 'up', 'bg-green-500'],
                ['Open Deals', $stats['open_deals'], '-3%', 'down', 'bg-amber-500'],
                ['Revenue', $currency->format($stats['revenue']), '+24%', 'up', 'bg-primary'],
            ];
        @endphp
        @foreach ($cards as [$title, $value, $change, $trend, $color])
            <div class="card p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-muted-foreground">{{ __($title) }}</p>
                        <p class="mt-0.5 text-lg font-bold">{{ $value }}</p>
                        <p class="mt-1 text-[11px] {{ $trend === 'up' ? 'text-green-500' : 'text-red-500' }}">{{ $change }}</p>
                    </div>
                    <div class="flex h-9 w-9 items-center justify-center rounded-md {{ $color }} text-white opacity-90">
                        <span class="text-sm font-bold">#</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="card p-4">
            <h2 class="mb-3 text-sm font-semibold">{{ __('Revenue Overview') }}</h2>
            <canvas id="revenueChart" height="160"></canvas>
        </div>
        <div class="card p-4">
            <h2 class="mb-3 text-sm font-semibold">{{ __('Leads Growth') }}</h2>
            <canvas id="leadsChart" height="160"></canvas>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="card p-4 lg:col-span-2">
            <h2 class="mb-3 text-sm font-semibold">{{ __('Recent Activity') }}</h2>
            <div class="space-y-4">
                @forelse ($recentActivities as $activity)
                    <div class="flex items-center justify-between border-b border-border/50 pb-3 last:border-0">
                        <div>
                            <p class="text-sm font-medium">{{ __($activity['action']) }}</p>
                            <p class="text-sm text-muted-foreground">{{ $activity['name'] }}</p>
                        </div>
                        <span class="text-xs text-muted-foreground">{{ $activity['time']->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-muted-foreground">{{ __('No recent activity') }}</p>
                @endforelse
            </div>
        </div>
        <div class="card p-4">
            <h2 class="mb-3 text-sm font-semibold">{{ __('Deals by Status') }}</h2>
            <canvas id="dealsChart" height="160"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.initChartsWhenReady(() => {
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: @json(array_column($revenueChart, 'month')),
            datasets: [{ label: '{{ __('Revenue') }}', data: @json(array_column($revenueChart, 'revenue')), borderColor: 'oklch(0.55 0.18 250)', fill: true, backgroundColor: 'oklch(0.55 0.18 250 / 0.2)', tension: 0.4 }]
        },
        options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { display: false } } }
    });
    new Chart(document.getElementById('leadsChart'), {
        type: 'bar',
        data: {
            labels: @json(array_column($leadsChart, 'month')),
            datasets: [{ label: '{{ __('Leads') }}', data: @json(array_column($leadsChart, 'leads')), backgroundColor: 'oklch(0.55 0.18 250)' }]
        },
        options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { display: false } } }
    });
    new Chart(document.getElementById('dealsChart'), {
        type: 'doughnut',
        data: {
            labels: @json(array_column($dealsByStatus, 'name')).map(name => {
                // simple runtime localization of status values
                const translations = {
                    'Negotiation': '{{ __('Negotiation') }}',
                    'Proposal': '{{ __('Proposal') }}',
                    'Won': '{{ __('Won') }}',
                    'Lost': '{{ __('Lost') }}'
                };
                return translations[name] || name;
            }),
            datasets: [{ data: @json(array_column($dealsByStatus, 'value')), backgroundColor: @json(array_column($dealsByStatus, 'color')) }]
        },
        options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
@endpush
