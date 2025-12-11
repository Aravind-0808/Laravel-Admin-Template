<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Traits\ApiResponse;
use App\Exceptions\UserNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    use ApiResponse;

    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of users
     * GET /api/users
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->input('per_page', 15);
            $users = $this->userService->getAllUsers($perPage);

            return $this->success([
                'users' => $users->items(),
                'pagination' => [
                    'current_page' => $users->currentPage(),
                    'per_page' => $users->perPage(),
                    'total' => $users->total(),
                    'last_page' => $users->lastPage(),
                ],
                'request' => [
                    'per_page' => $perPage,
                ]
            ], 'Users retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }

    /**
     * Store a newly created user
     * POST /api/users
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        try {
            $user = $this->userService->createUser($request->validated());

            return $this->success([
                'user' => $user,
                'request' => $request->validated()
            ], 'User created successfully', 201);
        } catch (\Exception $e) {
            return $this->error('Failed to create user', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified user
     * GET /api/users/{id}
     */
    public function show(int $id): JsonResponse
    {
        try {
            $user = $this->userService->getUserById($id);

            if (!$user) {
                return $this->notFound('User not found');
            }

            return $this->success([
                'user' => $user,
                'request' => ['id' => $id]
            ], 'User retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }

    /**
     * Update the specified user
     * PUT/PATCH /api/users/{id}
     */
    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        try {
            $user = $this->userService->getUserById($id);

            if (!$user) {
                return $this->notFound('User not found');
            }

            $this->userService->updateUser($user, $request->validated());
            $updatedUser = $this->userService->getUserById($id);

            return $this->success([
                'user' => $updatedUser,
                'request' => $request->validated()
            ], 'User updated successfully');
        } catch (\Exception $e) {
            return $this->error('Failed to update user', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified user
     * DELETE /api/users/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $user = $this->userService->getUserById($id);

            if (!$user) {
                return $this->notFound('User not found');
            }

            $this->userService->deleteUser($user);

            return $this->success([
                'deleted_user_id' => $id,
                'request' => ['id' => $id]
            ], 'User deleted successfully');
        } catch (\Exception $e) {
            return $this->error('Failed to delete user', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Toggle user status
     * PATCH /api/users/{id}/toggle-status
     */
    public function toggleStatus(int $id): JsonResponse
    {
        try {
            $user = $this->userService->getUserById($id);

            if (!$user) {
                return $this->notFound('User not found');
            }

            $this->userService->toggleUserStatus($user);
            $updatedUser = $this->userService->getUserById($id);

            return $this->success([
                'user' => $updatedUser,
                'request' => ['id' => $id]
            ], 'User status toggled successfully');
        } catch (\Exception $e) {
            return $this->error('Failed to toggle status', 500, ['message' => $e->getMessage()]);
        }
    }

    /**
     * Search users
     * GET /api/users/search
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->input('q', '');

            if (empty($query)) {
                return $this->error('Search query is required', 400);
            }

            $users = $this->userService->searchUsers($query);

            return $this->success([
                'users' => $users,
                'count' => $users->count(),
                'request' => [
                    'query' => $query
                ]
            ], 'Search completed successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }

    /**
     * Get active users
     * GET /api/users/active
     */
    public function activeUsers(): JsonResponse
    {
        try {
            $users = $this->userService->getActiveUsers();

            return $this->success([
                'users' => $users,
                'count' => $users->count()
            ], 'Active users retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError($e->getMessage());
        }
    }
}
