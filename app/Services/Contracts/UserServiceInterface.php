<?php

namespace App\Services\Contracts;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface UserServiceInterface extends ServiceInterface
{
    public function getAllUsers(int $perPage = 15): LengthAwarePaginator;
    
    public function getUserById(int $id): ?User;
    
    public function createUser(array $data): User;
    
    public function updateUser(User $user, array $data): bool;
    
    public function deleteUser(User $user): bool;
    
    public function toggleUserStatus(User $user): bool;
    
    public function getActiveUsers(): Collection;
    
    public function searchUsers(string $query): Collection;
}