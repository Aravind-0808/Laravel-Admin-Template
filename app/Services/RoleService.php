<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Support\Collection;

class RoleService
{
    public function getAllRoles(): Collection
    {
        return Role::all();
    }

    public function getRoleById(int $id): ?Role
    {
        return Role::find($id);
    }

    public function createRole(array $data): Role
    {
        return Role::create($data);
    }

    public function updateRole(Role $role, array $data): bool
    {
        return $role->update($data);
    }

    public function deleteRole(Role $role): bool
    {
        // Check if role has users
        if ($role->users()->count() > 0) {
            throw new \Exception('Cannot delete role with associated users');
        }
        
        return $role->delete();
    }

    public function getRoleWithUsers(int $id): ?Role
    {
        return Role::with('users')->find($id);
    }
}
