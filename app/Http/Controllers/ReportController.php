<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function __invoke(): View
    {
        $user = auth()->user();

        return view('reports.index', [
            'summary' => $this->reportService->summary($user),
            'monthlyRevenue' => $this->reportService->monthlyRevenue($user),
            'yearlyRevenue' => $this->reportService->yearlyRevenue($user),
            'leadSources' => $this->reportService->leadSources($user),
            'teamPerformance' => $this->reportService->teamPerformance($user),
        ]);
    }
}
