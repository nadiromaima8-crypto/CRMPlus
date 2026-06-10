<?php

namespace App\Services;

use App\Enums\DealStatus;
use App\Enums\LeadStatus;
use App\Models\Client;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardService
{
    public function stats(User $user): array
    {
        $clients = Client::count();
        $activeLeads = Lead::where('status', '!=', LeadStatus::Converted)->count();
        $openDeals = Deal::whereNotIn('status', [DealStatus::Won, DealStatus::Lost])->count();
        $revenue = Deal::where('status', DealStatus::Won)->sum('value');

        return [
            'clients' => $clients,
            'active_leads' => $activeLeads,
            'open_deals' => $openDeals,
            'revenue' => (float) $revenue,
        ];
    }

    public function revenueChart(User $user): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));

        return $months->map(function (Carbon $month) {
            $total = Deal::query()
                ->where('status', DealStatus::Won)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('value');

            return [
                'month' => $month->format('M'),
                'revenue' => (float) $total,
            ];
        })->values()->all();
    }

    public function dealsByStatus(User $user): array
    {
        $counts = Deal::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $colors = [
            'Won' => 'oklch(0.7 0.15 150)',
            'Negotiation' => 'oklch(0.55 0.18 250)',
            'Proposal' => 'oklch(0.7 0.15 80)',
            'Lost' => 'oklch(0.65 0.2 25)',
        ];

        return collect(DealStatus::cases())->map(fn ($status) => [
            'name' => $status->value,
            'value' => (int) ($counts[$status->value] ?? 0),
            'color' => $colors[$status->value] ?? 'oklch(0.5 0.1 250)',
        ])->filter(fn ($item) => $item['value'] > 0)->values()->all();
    }

    public function leadsChart(User $user): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));

        return $months->map(function (Carbon $month) {
            $count = Lead::query()
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();

            return [
                'month' => $month->format('M'),
                'leads' => $count,
            ];
        })->values()->all();
    }

    public function recentActivities(User $user): Collection
    {
        $activities = collect();

        Client::latest()->take(3)->get()->each(function ($client) use ($activities) {
            $activities->push([
                'action' => 'New client added',
                'name' => $client->fullName(),
                'time' => $client->created_at,
                'type' => 'client',
            ]);
        });

        Deal::where('status', DealStatus::Won)->latest()->take(3)->get()->each(function ($deal) use ($activities) {
            $activities->push([
                'action' => 'Deal closed',
                'name' => $deal->name,
                'time' => $deal->updated_at,
                'type' => 'deal',
            ]);
        });

        Lead::where('status', LeadStatus::Converted)->latest()->take(3)->get()->each(function ($lead) use ($activities) {
            $activities->push([
                'action' => 'Lead converted',
                'name' => $lead->fullName(),
                'time' => $lead->updated_at,
                'type' => 'lead',
            ]);
        });

        Task::where('completed', true)->latest()->take(3)->get()->each(function ($task) use ($activities) {
            $activities->push([
                'action' => 'Task completed',
                'name' => $task->title,
                'time' => $task->updated_at,
                'type' => 'task',
            ]);
        });

        return $activities->sortByDesc('time')->take(5)->values();
    }
}
