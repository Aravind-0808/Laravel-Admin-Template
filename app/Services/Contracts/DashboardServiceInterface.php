<?php

namespace App\Services\Contracts;

interface DashboardServiceInterface extends ServiceInterface
{
    public function getDashboardStats(): array;
    
    public function getUsersByRole(): array;
    
    public function getMonthlyRegistrations(int $months = 12): array;
    
    public function clearCache(): void;
}