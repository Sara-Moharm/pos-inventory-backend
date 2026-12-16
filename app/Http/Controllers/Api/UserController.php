<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequests\StoreUserRequest;
use App\Http\Requests\UserRequests\UpdateUserRequest;
use App\Http\Requests\UserRequests\UpdateOwnProfileRequest;
use App\Http\Requests\UserRequests\ChangeUserRoleRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
     public function __construct(
        protected UserService $userService
    ) {
        $this->userService = $userService;
    }

    // To get all users with pagination
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', User::class);
        $users = $this->userService->getAllUsers();

        return response()->json([
            'message' => 'Users retrieved successfully',
            'data' => $users,
        ], 200);
    }

    //To show a specific user by ID
    public function show(User $user): JsonResponse
    {
        $this->authorize('view', $user);

        $user = $this->userService->getUserById($user->id);

        return response()->json([
            'message' => 'User retrieved successfully',
            'data' => $user,
        ], 200);
    }

    //To create a new user
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->createUser(
            $request->validated()
        );

        return response()->json([
            'message' => 'User created successfully',
            'data' => $user,
        ], 201);
    }

    //To update a specific user by ID by the owner
    public function update(
        UpdateUserRequest $request,
        User $user
    ): JsonResponse {
        $updatedUser = $this->userService->updateUser(
            $user,
            $request->validated()
        );

        return response()->json([
            'message' => 'User updated successfully',
            'data' => $updatedUser,
        ], 200);
    }

    //To update the authenticated user's own profile
    public function updateOwnProfile(
    UpdateOwnProfileRequest $request
    ): JsonResponse {
        $user = $request->user();

        $updatedUser = $this->userService->updateOwnProfile(
            $user,
            $request->validated()
        );

        return response()->json([
            'message' => 'Profile updated successfully',
            'data' => $updatedUser,
        ], 200);
    }

    // To actuvate or deactivate a specific user by ID by the owner
    public function toggleActivationStatus(User $user): JsonResponse
    {
        $this->authorize('toggleActivationStatus', $user);

        $updatedUser = $this->userService->toggleActivationStatus($user);

        return response()->json([
            'message' => 'User status updated successfully',
            'data' => $updatedUser,
        ], 200);
    }

    // To change the role of a specific user by the owner

    public function changeRole(ChangeUserRoleRequest $request, User $user): JsonResponse
    {
        $updatedUser = $this->userService->changeRole(
            $user,
            $request->validated('role')
        );

        return response()->json([
            'message' => 'User role updated successfully.',
            'data' => $updatedUser,
        ], 200);
    }

    // To trash a specific user by ID by the owner
    public function destroy(User $user): JsonResponse
    {
        $this->authorize('delete', $user);

        $this->userService->deleteUser($user);

        return response()->json([
            'message' => 'User moved to trash successfully',
        ], 200);
    }

    // To restore a specific user by ID by the owner
    public function restore(int $id): JsonResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $this->authorize('restore', $user);

        $restoredUser = $this->userService->restoreUser($id);

        return response()->json([
            'message' => 'User restored successfully',
            'data' => $restoredUser,
        ], 200);
    }

    // To permanently delete a specific user by ID by the owner
    public function forceDestroy(int $id): JsonResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $this->authorize('forceDelete', $user);

        $this->userService->forceDeleteUser($id);

        return response()->json([
            'message' => 'User permanently deleted successfully',
        ], 200);
    }
}
