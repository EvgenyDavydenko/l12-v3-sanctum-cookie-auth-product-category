<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryIndexController;
use App\Http\Controllers\ProductIndexController;
use App\Http\Controllers\ProductShowController;
use App\Http\Controllers\ProductStoreController;
use App\Http\Controllers\ProductUpdateController;
use App\Http\Controllers\ProductDeleteController;

Route::get('/categories', CategoryIndexController::class);
Route::get('/products', ProductIndexController::class);
Route::get('/products/{product}', ProductShowController::class);

// ---------------------------------------------------------------
// Authentication (API - Session-based for SPA)
// ---------------------------------------------------------------
// Login endpoint - establishes session cookie for SPA
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

// Logout endpoint - destroys session and clears cookies
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// ---------------------------------------------------------------
// Protected API using Sanctum (session when stateful)
// ---------------------------------------------------------------
Route::middleware('auth:sanctum')->group(function (): void {
    // Session authenticated user info (SPA uses this; works with cookies)
    Route::get('/user', [AuthController::class, 'user'])->name('auth.user');

    Route::post('/products', ProductStoreController::class);
    Route::patch('/products/{product}', ProductUpdateController::class);
    Route::delete('/products/{product}', ProductDeleteController::class);
});