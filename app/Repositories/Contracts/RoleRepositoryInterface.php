<?php

namespace App\Repositories\Contracts;

use App\Models\Role;
use Illuminate\Support\Collection;

interface RoleRepositoryInterface extends RepositoryInterface
{
    public function getAllRoles(): Collection;
    
    public function getRoleWithUsers(int $id): ?Role;
}