<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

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
});