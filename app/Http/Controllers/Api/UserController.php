<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequests\StoreUserRequest;
use App\Http\Requests\UserRequests\ChangeUserRoleRequest;
use App\Http\Requests\UserRequests\UpdateAvatarRequest;
use App\Http\Requests\UserRequests\UpdateOwnPersonalInfoRequest;
use App\Http\Requests\UserRequests\UpdateUserPersonalInfoRequest;
use App\Http\Requests\UserRequests\UpdateOwnPasswordRequest;
use App\Http\Requests\UserRequests\ResetUserPasswordRequest;
use App\Http\Requests\UserRequests\UserIndexRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
     public function __construct(
        protected UserService $userService
    ) {
        $this->userService = $userService;
    }

    // To get all users with pagination
    public function index(UserIndexRequest $request): JsonResponse
    {
        $users = $this->userService->getUsers(
            $request->validated()
        );

        return response()->json([
            'message' => 'Users retrieved successfully',
            'data' => UserResource::collection($users),
        ], 200);
    }

    //To show a specific user by ID
    public function show(User $user): JsonResponse
    {
        $this->authorize('view', $user);

        // $user = $this->userService->getUserById($user->id);

        return response()->json([
            'message' => 'User retrieved successfully',
            'data' => new UserResource($user),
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
            'data' => new UserResource($user),
        ], 201);
    }

    // To update the user's avatar
    public function updateAvatar(
        UpdateAvatarRequest $request
    ): JsonResponse {
        $user = $this->userService->updateAvatar(
            $request->user(),
            $request->file('avatar')
        );

        return response()->json([
            'message' => 'Avatar updated successfully.',
            'data' => new UserResource($user),
        ], 200);
    }

    // To remove the authenticated user's avatar
    public function removeAvatar(
        Request $request
    ): JsonResponse {
        $user = $request->user();

        $this->authorize('updateOwnProfile', $user);

        $updatedUser = $this->userService->removeAvatar($user);

        return response()->json([
            'message' => 'Avatar removed successfully.',
            'data' => new UserResource($updatedUser),
        ], 200);
    }

    // To update the authenticated user's personal information
    public function updateOwnPersonalInfo(
        UpdateOwnPersonalInfoRequest $request
    ): JsonResponse {
        $user = $this->userService->updateOwnPersonalInfo(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Personal information updated successfully.',
            'data' => new UserResource($user),
        ], 200);
    }

    // To update another user's personal information by the owner
    public function updateUserPersonalInfo(
        UpdateUserPersonalInfoRequest $request,
        User $user
    ): JsonResponse {
        $updatedUser = $this->userService->updateUserPersonalInfo(
            $user,
            $request->validated()
        );

        return response()->json([
            'message' => 'User personal information updated successfully.',
            'data' => new UserResource($updatedUser),
        ], 200);
    }

    // To update the authenticated user's password
    public function updateOwnPassword(
        UpdateOwnPasswordRequest $request
    ): JsonResponse {
        $user = $this->userService->updateOwnPassword(
            $request->user(),
            $request->validated('password')
        );

        return response()->json([
            'message' => 'Password updated successfully.',
            'data' => new UserResource($user),
        ], 200);
    }
    // To reset another user's password by the owner
    public function resetUserPassword(
        ResetUserPasswordRequest $request,
        User $user
    ): JsonResponse {
        $updatedUser = $this->userService->resetUserPassword(
            $user,
            $request->validated('password')
        );

        return response()->json([
            'message' => 'User password reset successfully.',
            'data' => new UserResource($updatedUser),
        ], 200);
    }
   

    // To actuvate or deactivate a specific user by ID by the owner
    public function toggleActivationStatus(User $user): JsonResponse
    {
        $this->authorize('toggleActivationStatus', $user);

        $updatedUser = $this->userService->toggleActivationStatus($user);

        return response()->json([
            'message' => 'User status updated successfully',
            'data' => new UserResource($updatedUser),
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
            'data' => new UserResource($updatedUser),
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

    // To get trashed users by the owner
    public function trashed(UserIndexRequest $request)
    {
        $users = $this->userService->getTrashedUsers(
            $request->validated()
        );

         return response()->json([
            'message' => 'Trashed users retrieved successfully',
            'data' => UserResource::collection($users),
        ], 200);
    }

    // To restore a specific user by ID by the owner
    public function restore(int $id): JsonResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $this->authorize('restore', $user);

        $restoredUser = $this->userService->restoreUser($user);

        return response()->json([
            'message' => 'User restored successfully',
            'data' => new UserResource($restoredUser),
        ], 200);
    }

    // To permanently delete a specific user by ID by the owner
    public function forceDestroy(int $id): JsonResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $this->authorize('forceDelete', $user);

        $this->userService->forceDeleteUser($user);

        return response()->json([
            'message' => 'User permanently deleted successfully',
        ], 200);
    }
}
