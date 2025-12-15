<?php

namespace App\Services;

use App\Models\Role;
use App\Services\Contracts\RoleServiceInterface;
use App\Repositories\Contracts\RoleRepositoryInterface;
use Illuminate\Support\Collection;

class RoleService implements RoleServiceInterface
{
    protected RoleRepositoryInterface $roleRepository;

    public function __construct(RoleRepositoryInterface $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    public function getAllRoles(): Collection
    {
        return $this->roleRepository->getAllRoles();
    }

    public function getRoleById(int $id): ?Role
    {
        return $this->roleRepository->find($id);
    }

    public function createRole(array $data): Role
    {
        return $this->roleRepository->create($data);
    }

    public function updateRole(Role $role, array $data): bool
    {
        return $this->roleRepository->update($role->id, $data);
    }

    public function deleteRole(Role $role): bool
    {
        // Check if role has users
        if ($role->users()->count() > 0) {
            throw new \Exception('Cannot delete role with associated users');
        }
        
        return $this->roleRepository->delete($role->id);
    }

    public function getRoleWithUsers(int $id): ?Role
    {
        return $this->roleRepository->getRoleWithUsers($id);
    }
}
