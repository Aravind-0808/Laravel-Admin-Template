<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Exceptions\UserNotFoundException;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getAllUsers(10);
        return view('admin.tables.user', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.tables.user-form', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        Log::info('User store request received', ['request' => $request->validated()]);

        try {
            $user = $this->userService->createUser($request->validated());
            Log::info('User created successfully', ['email' => $user->email]);

            return redirect()->route('admin.users.index')
                ->with('success', 'User created successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to create user', ['exception' => $e->getMessage()]);
            return back()->withInput()->withErrors(['error' => 'Failed to create user. Check logs for details.']);
        }
    }

    public function show(User $user)
    {
        return view('admin.tables.user-show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.tables.user-form', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        try {
            $this->userService->updateUser($user, $request->validated());

            return redirect()->route('admin.users.index')
                ->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to update user', ['exception' => $e->getMessage()]);
            return back()->withInput()->withErrors(['error' => 'Failed to update user.']);
        }
    }

    public function destroy(User $user)
    {
        try {
            $this->userService->deleteUser($user);

            return redirect()->route('admin.users.index')
                ->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete user', ['exception' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Failed to delete user.']);
        }
    }
}