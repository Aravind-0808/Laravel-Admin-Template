<?php

namespace App\Services;

use App\Models\User;
use App\Enums\UserStatus;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class UserService
{
    public function getAllUsers(int $perPage = 15): LengthAwarePaginator
    {
        return User::with('role')->latest()->paginate($perPage);
    }

    public function getUserById(int $id): ?User
    {
        return User::with('role')->find($id);
    }

    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        $data['status'] = $data['status'] ?? UserStatus::ACTIVE->value;
        
        return User::create($data);
    }

    public function updateUser(User $user, array $data): bool
    {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $user->update($data);
    }

    public function deleteUser(User $user): bool
    {
        return $user->delete();
    }

    public function toggleUserStatus(User $user): bool
    {
        $user->status = $user->status === UserStatus::ACTIVE->value 
            ? UserStatus::INACTIVE->value 
            : UserStatus::ACTIVE->value;
        
        return $user->save();
    }

    public function getActiveUsers(): Collection
    {
        return User::where('status', UserStatus::ACTIVE->value)->get();
    }

    public function searchUsers(string $query): Collection
    {
        return User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->with('role')
            ->get();
    }
}
