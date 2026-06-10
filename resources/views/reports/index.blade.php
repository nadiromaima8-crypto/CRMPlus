@extends('layouts.app')
@section('title', __('Reports'))
@section('content')
@php $currency = auth()->user()->currency; @endphp
<div class="space-y-4" data-charts>
    <div class="page-header">
        <h1>{{ __('Reports') }}</h1>
        <p>{{ __('Analytics and performance insights') }}</p>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ([['Total Clients', $summary['total_clients']], ['Converted Leads', $summary['converted_leads']], ['Won Deals', $summary['won_deals']], ['Total Revenue', $currency->format($summary['total_revenue'])], ['Pending Tasks', $summary['pending_tasks']]] as [$label, $value])
            <div class="card p-3"><p class="text-xs text-muted-foreground">{{ __($label) }}</p><p class="text-lg font-bold">{{ $value }}</p></div>
        @endforeach
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="card p-4"><h2 class="mb-3 text-sm font-semibold">{{ __('Monthly Revenue') }}</h2><canvas id="monthlyRevenue" height="160"></canvas></div>
        <div class="card p-4"><h2 class="mb-3 text-sm font-semibold">{{ __('Yearly Revenue') }}</h2><canvas id="yearlyRevenue" height="160"></canvas></div>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="card p-4"><h2 class="mb-3 text-sm font-semibold">{{ __('Lead Sources') }}</h2><canvas id="leadSources" height="160"></canvas></div>
        <div class="card p-4">
            <h2 class="mb-3 text-sm font-semibold">{{ __('Team Performance') }}</h2>
            <div class="space-y-3">
                @forelse ($teamPerformance as $member)
                    <div>
                        <div class="mb-1 flex justify-between text-xs"><span>{{ $member['name'] }}</span><span>{{ $member['rate'] }}%</span></div>
                        <div class="h-1.5 rounded-full bg-muted"><div class="h-1.5 rounded-full bg-primary" style="width: {{ $member['rate'] }}%"></div></div>
                    </div>
                @empty
                    <p class="text-xs text-muted-foreground">{{ __('No team data available') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.initChartsWhenReady(() => {
    new Chart(document.getElementById('monthlyRevenue'), { type: 'bar', data: { labels: @json(array_column($monthlyRevenue, 'month')), datasets: [{ data: @json(array_column($monthlyRevenue, 'revenue')), backgroundColor: 'oklch(0.55 0.18 250)' }] }, options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { display: false } } } });
    new Chart(document.getElementById('yearlyRevenue'), { type: 'line', data: { labels: @json(array_column($yearlyRevenue, 'year')), datasets: [{ data: @json(array_column($yearlyRevenue, 'revenue')), borderColor: 'oklch(0.55 0.18 250)', tension: 0.4 }] }, options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { display: false } } } });
    new Chart(document.getElementById('leadSources'), { type: 'pie', data: { labels: @json(array_column($leadSources, 'source')).map(s => {
        // runtime localization of lead source labels
        const translations = {
            'Cold Call': '{{ __('Cold Call') }}',
            'Referral': '{{ __('Referral') }}',
            'Website': '{{ __('Website') }}',
            'Social Media': '{{ __('Social Media') }}',
            'Partner': '{{ __('Partner') }}',
            'Other': '{{ __('Other') }}'
        };
        return translations[s] || s;
    }), datasets: [{ data: @json(array_column($leadSources, 'count')), backgroundColor: ['#3b82f6','#22c55e','#f59e0b','#ef4444','#8b5cf6'] }] }, options: { responsive: true, maintainAspectRatio: true } });
});
</script>
@endpush
