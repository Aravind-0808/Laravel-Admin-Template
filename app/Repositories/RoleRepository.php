<?php

namespace App\Repositories;

use App\Models\Role;
use App\Repositories\Contracts\RoleRepositoryInterface;
use Illuminate\Support\Collection;

class RoleRepository implements RoleRepositoryInterface
{
    protected Role $model;

    public function __construct(Role $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?Role
    {
        return $this->model->find($id);
    }

    public function create(array $data): Role
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $role = $this->find($id);
        return $role ? $role->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $role = $this->find($id);
        return $role ? $role->delete() : false;
    }

    public function findBy(string $field, mixed $value): ?Role
    {
        return $this->model->where($field, $value)->first();
    }

    public function findAllBy(string $field, mixed $value): Collection
    {
        return $this->model->where($field, $value)->get();
    }

    public function getAllRoles(): Collection
    {
        return $this->all();
    }

    public function getRoleWithUsers(int $id): ?Role
    {
        return $this->model->with('users')->find($id);
    }
}