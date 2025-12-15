<?php

namespace App\Services;

use App\Models\User;
use App\Enums\UserStatus;
use App\Services\Contracts\UserServiceInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class UserService implements UserServiceInterface
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAllUsers(int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->paginate($perPage);
    }

    public function getUserById(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        $data['status'] = $data['status'] ?? UserStatus::ACTIVE->value;
        
        return $this->userRepository->create($data);
    }

    public function updateUser(User $user, array $data): bool
    {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->userRepository->update($user->id, $data);
    }

    public function deleteUser(User $user): bool
    {
        return $this->userRepository->delete($user->id);
    }

    public function toggleUserStatus(User $user): bool
    {
        $newStatus = $user->status === UserStatus::ACTIVE->value 
            ? UserStatus::INACTIVE->value 
            : UserStatus::ACTIVE->value;
        
        return $this->userRepository->update($user->id, ['status' => $newStatus]);
    }

    public function getActiveUsers(): Collection
    {
        return $this->userRepository->getActiveUsers();
    }

    public function searchUsers(string $query): Collection
    {
        return $this->userRepository->search($query);
    }
}
