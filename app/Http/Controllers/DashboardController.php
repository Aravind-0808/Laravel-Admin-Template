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
        $stats = $this->dashboardService->getDashboardStats();
        
        return view('admin.index', [
            'totalUsers' => $stats['totalUsers'],
            'totalRoles' => $stats['totalRoles'],
            'activeUsers' => $stats['activeUsers'],
            'inactiveUsers' => $stats['inactiveUsers'],
        ]);
    }

    public function getDashboardData(Request $request)
    {
        $stats = $this->dashboardService->getDashboardStats();
        
        return response()->json($stats);
    }
}


