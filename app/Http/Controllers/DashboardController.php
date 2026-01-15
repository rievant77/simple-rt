<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $stats = $this->dashboardService->getMainStats();
        $demographics = $this->dashboardService->getDemographics();
        $alerts = $this->dashboardService->getAlerts();
        $activities = $this->dashboardService->getRecentActivities();
        $monthlyTrend = $this->dashboardService->getMonthlyTrend();

        return view('admin.dashboard', compact(
            'stats',
            'demographics',
            'alerts',
            'activities',
            'monthlyTrend'
        ));
    }

    /**
     * API endpoint for dashboard data (for AJAX refresh).
     */
    public function data()
    {
        return response()->json([
            'stats' => $this->dashboardService->getMainStats(),
            'alerts' => $this->dashboardService->getAlerts(),
            'activities' => $this->dashboardService->getRecentActivities(5),
        ]);
    }
}
