<?php

namespace App\Services\Contracts;

use App\Models\Role;
use Illuminate\Support\Collection;

interface RoleServiceInterface extends ServiceInterface
{
    public function getAllRoles(): Collection;
    
    public function getRoleById(int $id): ?Role;
    
    public function createRole(array $data): Role;
    
    public function updateRole(Role $role, array $data): bool;
    
    public function deleteRole(Role $role): bool;
    
    public function getRoleWithUsers(int $id): ?Role;
}