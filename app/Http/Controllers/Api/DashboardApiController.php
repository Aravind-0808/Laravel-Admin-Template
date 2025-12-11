<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    use ApiResponse;

    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Get dashboard statistics
     * GET /api/dashboard/stats
     */
    public function stats(Request $request): JsonResponse
    {
        try {
            $stats = $this->dashboardService->getDashboardStats();

            return $this->success([
                'stats' => $stats,
                'request' => [
                    'timestamp' => now()->toDateTimeString()
                ]
            ], 'Dashboard statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }

    /**
     * Get users by role
     * GET /api/dashboard/users-by-role
     */
    public function usersByRole(Request $request): JsonResponse
    {
        try {
            $data = $this->dashboardService->getUsersByRole();

            return $this->success([
                'data' => $data,
                'request' => [
                    'timestamp' => now()->toDateTimeString()
                ]
            ], 'Users by role retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }

    /**
     * Get monthly registrations
     * GET /api/dashboard/monthly-registrations
     */
    public function monthlyRegistrations(Request $request): JsonResponse
    {
        try {
            $months = $request->input('months', 12);
            $data = $this->dashboardService->getMonthlyRegistrations($months);

            return $this->success([
                'data' => $data,
                'request' => [
                    'months' => $months,
                    'timestamp' => now()->toDateTimeString()
                ]
            ], 'Monthly registrations retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }

    /**
     * Clear dashboard cache
     * POST /api/dashboard/clear-cache
     */
    public function clearCache(Request $request): JsonResponse
    {
        try {
            $this->dashboardService->clearCache();

            return $this->success([
                'request' => [
                    'timestamp' => now()->toDateTimeString()
                ]
            ], 'Dashboard cache cleared successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }
}
