<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Services\RoleService;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Exceptions\RoleHasUsersException;
use Illuminate\Support\Facades\Log;

class RoleController extends Controller
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function index()
    {
        $roles = $this->roleService->getAllRoles();
        return view('admin.tables.role', compact('roles'));
    }

    public function create()
    {
        return view('admin.tables.role-form');
    }

    public function store(StoreRoleRequest $request)
    {
        try {
            $this->roleService->createRole($request->validated());

            return redirect()->route('roles.index')
                ->with('success', 'Role created successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to create role', ['exception' => $e->getMessage()]);
            return back()->withInput()->withErrors(['error' => 'Failed to create role.']);
        }
    }

    public function show(Role $role)
    {
        return view('admin.tables.role-show', compact('role'));
    }

    public function edit(Role $role)
    {
        return view('admin.tables.role-form', compact('role'));
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        try {
            $this->roleService->updateRole($role, $request->validated());

            return redirect()->route('roles.index')
                ->with('success', 'Role updated successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to update role', ['exception' => $e->getMessage()]);
            return back()->withInput()->withErrors(['error' => 'Failed to update role.']);
        }
    }

    public function destroy(Role $role)
    {
        try {
            $this->roleService->deleteRole($role);

            return redirect()->route('roles.index')
                ->with('success', 'Role deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}