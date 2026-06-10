<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function __invoke(): View
    {
        $user = auth()->user();

        return view('dashboard', [
            'stats' => $this->dashboardService->stats($user),
            'revenueChart' => $this->dashboardService->revenueChart($user),
            'dealsByStatus' => $this->dashboardService->dealsByStatus($user),
            'leadsChart' => $this->dashboardService->leadsChart($user),
            'recentActivities' => $this->dashboardService->recentActivities($user),
        ]);
    }
}
