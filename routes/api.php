<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;


// API to user logout: POST:http://localhost:8000/api/user/login
Route::post('/user/login', [AuthController::class, 'login']);
// API to user logout: POST:http://localhost:8000/api/user/logout
Route::post('/user/logout', [AuthController::class, 'logout']);
// API to get the currently authenticated user's information
// GET: http://localhost:8000/api/user/me
Route::get('/user/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
