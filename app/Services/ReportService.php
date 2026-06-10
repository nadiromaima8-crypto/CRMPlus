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

class ReportService
{
    public function monthlyRevenue(User $user): array
    {
        return collect(range(11, 0))->map(function ($i) {
            $month = now()->subMonths($i);

            return [
                'month' => $month->format('M Y'),
                'revenue' => (float) Deal::query()
                    ->where('status', DealStatus::Won)
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('value'),
            ];
        })->values()->all();
    }

    public function yearlyRevenue(User $user): array
    {
        return collect(range(4, 0))->map(function ($i) {
            $year = now()->subYears($i)->year;

            return [
                'year' => (string) $year,
                'revenue' => (float) Deal::query()
                    ->where('status', DealStatus::Won)
                    ->whereYear('created_at', $year)
                    ->sum('value'),
            ];
        })->values()->all();
    }

    public function leadSources(User $user): array
    {
        return Lead::query()
            ->selectRaw('source, count(*) as total')
            ->groupBy('source')
            ->get()
            ->map(fn ($row) => [
                'source' => $row->source ?: 'Unknown',
                'count' => (int) $row->total,
            ])
            ->values()
            ->all();
    }

    public function teamPerformance(User $user): array
    {
        return Task::query()
            ->whereNotNull('assigned_to')
            ->selectRaw('assigned_to, count(*) as total, sum(CASE WHEN completed = 1 THEN 1 ELSE 0 END) as completed')
            ->groupBy('assigned_to')
            ->get()
            ->map(fn ($row) => [
                'name' => $row->assigned_to,
                'tasks' => (int) $row->total,
                'completed' => (int) $row->completed,
                'rate' => $row->total > 0 ? round(($row->completed / $row->total) * 100) : 0,
            ])
            ->values()
            ->all();
    }

    public function summary(User $user): array
    {
        return [
            'total_clients' => Client::count(),
            'converted_leads' => Lead::where('status', LeadStatus::Converted)->count(),
            'won_deals' => Deal::where('status', DealStatus::Won)->count(),
            'total_revenue' => (float) Deal::where('status', DealStatus::Won)->sum('value'),
            'pending_tasks' => Task::where('completed', false)->count(),
        ];
    }
}
