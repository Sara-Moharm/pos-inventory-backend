<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController, UserController, ActivityLogController, CustomerController, BranchController};


// API to user logout: POST:http://127.0.0.1:8000/api/user/login
Route::post('/user/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (){
    // API to get the currently authenticated user's information
    // GET: http://127.0.0.1:8000/api/user/me
    Route::get('/user/me', [AuthController::class, 'me']);
    Route::middleware('role:owner')->group(function () {
        // Get all users (Owner only)
        // GET: http://127.0.0.1:8000/api/users
        Route::get('/users', [UserController::class, 'index']);
        // Create a new user (Owner only)
        // POST: http://127.0.0.1:8000/api/users
        Route::post('/users', [UserController::class, 'store']);
        // Get a specific user
        // GET: http://127.0.0.1:8000/api/users/{user}
        Route::get('/users/{user}', [UserController::class, 'show']);
        // Update a specific user (Owner only)
        // PATCH: http://127.0.0.1:8000/api/users/{user}
        Route::patch('/users/{user}', [UserController::class, 'update']);
        // Owner updates another user's personal information
        // PATCH: http://127.0.1:8000/api/users/{user}/personal-info
        Route::patch('/users/{user}/personal-info', [UserController::class, 'updateUserPersonalInfo']);
        // Owner resets another user's password
        // PATCH: http://127.0.1:8000/api/users/{user}/password
        Route::patch('/users/{user}/password', [UserController::class, 'resetUserPassword']);
        // Activate or deactivate a user (Owner only)
        // PATCH: http://127.0.1:8000/api/users/{user}/toggle-status
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleActivationStatus']);
        // Move a user to trash (Owner only)
        // DELETE: http://127.0.1:8000/api/users/{user}
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        // Restore a soft-deleted user (Owner only)
        // PATCH: http://127.0.1:8000/api/users/{id}/restore
        Route::patch('/users/{id}/restore', [UserController::class, 'restore']);
        // Permanently delete a soft-deleted user (Owner only)
        // DELETE: http://127.0.1:8000/api/users/{id}/force-delete
        Route::delete('/users/{id}/force-delete', [UserController::class, 'forceDestroy']);
        // Change a user's role (Owner only)
        // PATCH: http://127.0.1:8000/api/users/{user}/role
        Route::patch('/users/{user}/role', [UserController::class, 'changeRole']);
        // Activity logs (Owner only)
        // GET: http://127.0.1:8000/api/activity-logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index']);
        // Toggle customer activation status (Owner only)
        Route::patch('/customers/{customer}/toggle-status', [CustomerController::class, 'toggleActivationStatus']);
        // Get all branches (Owner only)
        // GET: http://127.0.1:8000/api/branches
        Route::get('/branches', [BranchController::class, 'index']);
        // Get a specific branch (Owner only)
        // GET: http://127.0.1:8000/api/branches/{branch}
        Route::get('/branches/{branch}', [BranchController::class, 'show']);
        // Create a new branch (Owner only)
        // POST: http://127.0.1:8000/api/branches
        Route::post('/branches', [BranchController::class, 'store']);
        // Update a specific branch (Owner only)
        // PATCH: http://127.0.1:8000/api/branches/{branch}
        Route::patch('/branches/{branch}', [BranchController::class, 'update']);
        // Toggle branch activation status (Owner only)
        // PATCH: http://127.0.1:8000/api/branches/{branch}/toggle-status
        Route::patch(
            '/branches/{branch}/toggle-status',
            [BranchController::class, 'toggleActivationStatus']
        );
        // Get users of a specific branch with optional filters (Owner only)
        // GET: http://127.0.1:8000/api/branches/{branch}/users
        Route::get(
            '/branches/{branch}/users',
            [BranchController::class, 'users']
        );
    });
    // Owner and Manager
    Route::middleware('role:owner|manager')->group(function () {
        // Get all customers
        Route::get('/customers', [CustomerController::class, 'index']);
        // Get a specific customer
        Route::get('/customers/{customer}', [CustomerController::class, 'show']);
        // Create a new customer
        Route::post('/customers', [CustomerController::class, 'store']);
        // Update a customer
        Route::patch('/customers/{customer}', [CustomerController::class, 'update']);
        // Soft delete a customer
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy']);
        // Restore a soft-deleted customer
        Route::patch('/customers/{customerId}/restore', [CustomerController::class, 'restore']);
        // Permanently delete a customer
        Route::delete('/customers/{customerId}/force-delete', [CustomerController::class, 'forceDelete']);
    });
    // Update the authenticated user's avatar
    // PATCH: http://127.0.1:8000/api/user/avatar
    Route::post('/user/avatar', [UserController::class, 'updateAvatar']);
    // Remove the authenticated user's avatar
    // DELETE: http://127.0.1:8000/api/user/avatar
    Route::delete('/user/avatar', [UserController::class, 'removeAvatar']);
    // Update authenticated user's personal information
    // PATCH: http://127.0.1:8000/api/user/profile/personal-info
    Route::patch('/user/profile/personal-info', [UserController::class, 'updateOwnPersonalInfo']);
    // Change authenticated user's password
    // PATCH: http://127.0.1:8000/api/user/password
    Route::patch('/user/password', [UserController::class, 'updateOwnPassword']);
    // API to user logout: POST:http://127.0.0.1:8000/api/user/logout
    Route::post('/user/logout', [AuthController::class, 'logout']);
});
