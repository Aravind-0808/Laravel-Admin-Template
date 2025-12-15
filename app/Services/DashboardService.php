<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use App\Services\Contracts\DashboardServiceInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\RoleRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class DashboardService implements DashboardServiceInterface
{
    protected UserRepositoryInterface $userRepository;
    protected RoleRepositoryInterface $roleRepository;

    public function __construct(UserRepositoryInterface $userRepository, RoleRepositoryInterface $roleRepository)
    {
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
    }

    private const CACHE_TTL = 300; // 5 minutes

    public function getDashboardStats(): array
    {
        return Cache::remember('dashboard_stats', self::CACHE_TTL, function () {
            return [
                'totalUsers' => $this->userRepository->all()->count(),
                'totalRoles' => $this->roleRepository->all()->count(),
                'activeUsers' => $this->userRepository->getActiveUsers()->count(),
                'inactiveUsers' => $this->userRepository->getInactiveUsers()->count(),
            ];
        });
    }

    public function getUsersByRole(): array
    {
        return Cache::remember('users_by_role', self::CACHE_TTL, function () {
            return $this->roleRepository->all()->map(function ($role) {
                return [
                    'role' => $role->name,
                    'count' => $role->users_count ?? $role->users()->count(),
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
