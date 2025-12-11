<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    private const CACHE_TTL = 300; // 5 minutes

    public function getDashboardStats(): array
    {
        return Cache::remember('dashboard_stats', self::CACHE_TTL, function () {
            return [
                'totalUsers' => User::count(),
                'totalRoles' => Role::count(),
                'activeUsers' => User::where('status', 1)->count(),
                'inactiveUsers' => User::where('status', 0)->count(),
            ];
        });
    }

    public function getUsersByRole(): array
    {
        return Cache::remember('users_by_role', self::CACHE_TTL, function () {
            return Role::withCount('users')->get()->map(function ($role) {
                return [
                    'role' => $role->name,
                    'count' => $role->users_count,
                ];
            })->toArray();
        });
    }

    public function getMonthlyRegistrations(int $months = 12): array
    {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            
            $data[] = [
                'month' => $date->format('M'),
                'count' => $count,
            ];
        }
        return $data;
    }

    public function clearCache(): void
    {
        Cache::forget('dashboard_stats');
        Cache::forget('users_by_role');
    }
}
