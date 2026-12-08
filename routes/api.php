<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\LoginController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

// Endpoint publik
Route::post('/login', [LoginController::class, 'loginApi']);
Route::post('/register', [LoginController::class, 'registerApi']);

Route::get('/projects', function () {
    return Project::query()
        ->select(['id', 'title', 'description', 'teknologi', 'status'])
        ->orderByDesc('id')
        ->paginate(10);
});

// Endpoint yang membutuhkan autentikasi Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users-list', [UserController::class, 'getData']);
    Route::apiResource('users', UserController::class);
    Route::post('/logout', [LoginController::class, 'logoutApi']);
});