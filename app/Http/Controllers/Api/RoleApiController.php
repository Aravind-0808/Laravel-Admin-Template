<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RoleService;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleApiController extends Controller
{
    use ApiResponse;

    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Display a listing of roles
     * GET /api/roles
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $roles = $this->roleService->getAllRoles();

            return $this->success([
                'roles' => $roles,
                'count' => $roles->count(),
                'request' => [
                    'timestamp' => now()->toDateTimeString()
                ]
            ], 'Roles retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }

    /**
     * Store a newly created role
     * POST /api/roles
     */
    public function store(StoreRoleRequest $request): JsonResponse
    {
        try {
            $role = $this->roleService->createRole($request->validated());

            return $this->success([
                'role' => $role,
                'request' => $request->validated()
            ], 'Role created successfully', 201);
        } catch (\Exception $e) {
            return $this->error('Failed to create role', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified role
     * GET /api/roles/{id}
     */
    public function show(int $id): JsonResponse
    {
        try {
            $role = $this->roleService->getRoleById($id);

            if (!$role) {
                return $this->notFound('Role not found');
            }

            return $this->success([
                'role' => $role,
                'request' => ['id' => $id]
            ], 'Role retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }

    /**
     * Update the specified role
     * PUT/PATCH /api/roles/{id}
     */
    public function update(UpdateRoleRequest $request, int $id): JsonResponse
    {
        try {
            $role = $this->roleService->getRoleById($id);

            if (!$role) {
                return $this->notFound('Role not found');
            }

            $this->roleService->updateRole($role, $request->validated());
            $updatedRole = $this->roleService->getRoleById($id);

            return $this->success([
                'role' => $updatedRole,
                'request' => $request->validated()
            ], 'Role updated successfully');
        } catch (\Exception $e) {
            return $this->error('Failed to update role', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified role
     * DELETE /api/roles/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $role = $this->roleService->getRoleById($id);

            if (!$role) {
                return $this->notFound('Role not found');
            }

            $this->roleService->deleteRole($role);

            return $this->success([
                'deleted_role_id' => $id,
                'request' => ['id' => $id]
            ], 'Role deleted successfully');
        } catch (\Exception $e) {
            return $this->error('Failed to delete role', 422, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Get role with users
     * GET /api/roles/{id}/users
     */
    public function getRoleWithUsers(int $id): JsonResponse
    {
        try {
            $role = $this->roleService->getRoleWithUsers($id);

            if (!$role) {
                return $this->notFound('Role not found');
            }

            return $this->success([
                'role' => $role,
                'users_count' => $role->users->count(),
                'request' => ['id' => $id]
            ], 'Role with users retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }
}
