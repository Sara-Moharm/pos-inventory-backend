<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController, UserController};


// API to user logout: POST:http://127.0.0.1:8000/api/user/login
Route::post('/user/login', [AuthController::class, 'login']);
// API to user logout: POST:http://127.0.0.1:8000/api/user/logout
Route::post('/user/logout', [AuthController::class, 'logout']);


Route::middleware('auth:sanctum')->group(function (){
    // API to get the currently authenticated user's information
    // GET: http://127.0.0.1:8000/api/user/me
    Route::get('/user/me', [AuthController::class, 'me']);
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
    // Update authenticated user's own profile (Owner / Manager / Employee)
    // PATCH: http://127.0.1:8000/api/user/profile
    // Route::patch('/user/profile', [UserController::class, 'updateOwnProfile']);
    // Update the authenticated user's avatar
    // PATCH: http://127.0.1:8000/api/user/avatar
    Route::post('/user/avatar', [UserController::class, 'updateAvatar']);
    // Remove the authenticated user's avatar
    // DELETE: http://127.0.1:8000/api/user/avatar
    Route::delete('/user/avatar', [UserController::class, 'removeAvatar']);
    // Update authenticated user's personal information
    // PATCH: http://127.0.1:8000/api/user/profile/personal-info
    Route::patch('/user/profile/personal-info', [UserController::class, 'updateOwnPersonalInfo']);
    // Owner updates another user's personal information
    // PATCH: http://127.0.1:8000/api/users/{user}/personal-info
    Route::patch('/users/{user}/personal-info', [UserController::class, 'updateUserPersonalInfo']);
    // Change authenticated user's password
    // PATCH: http://127.0.1:8000/api/user/password
    Route::patch('/user/password', [UserController::class, 'updateOwnPassword']);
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
    // PATCH: http://127.0.1:8000/api/users/{user}/restore
    Route::patch('/users/{id}/restore', [UserController::class, 'restore']);
    // Permanently delete a soft-deleted user (Owner only)
    // DELETE: http://127.0.1:8000/api/users/{user}/force-delete
    Route::delete('/users/{id}/force-delete', [UserController::class, 'forceDestroy']);
    // Change a user's role (Owner only)
    // PATCH: http://127.0.1:8000/api/users/{user}/role
    Route::patch('/users/{user}/role', [UserController::class, 'changeRole']);
});
