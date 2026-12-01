<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint Public (Auth)
Route::post('/login', [LoginController::class, 'loginApi']);
Route::post('/register', [LoginController::class, 'registerApi']);

// Endpoint Protected (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users-list', [UserController::class, 'getData']);
    Route::apiResource('users', UserController::class);
    Route::post('/logout', [LoginController::class, 'logoutApi']);
});
