<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * Handle user login for SPA application.
     * Uses session-based authentication via cookies.
     * CSRF protection must be initialized from frontend first.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $request->session()->regenerate();

        return response()->json([
            'message' => 'Login successful',
        ], Response::HTTP_OK);
    }

    /**
     * Revoke the current access token.
     */
    public function logout(Request $request): JsonResponse
    {
        // Для Sanctum с Cookie-аутентификацией используется guard 'web'
        Auth::guard('web')->logout();

        // Инвалидация сессии и регенерация CSRF-токена
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Явно удаляем сессионную куку
        $cookie = cookie()->forget(config('session.cookie'));

        // Возвращаем успешный ответ с удалением куки
        return response()->json([
            'message' => 'Logged out successfully',
        ], Response::HTTP_OK)->withCookie($cookie);
    }

    /**
     * Return the authenticated user.
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ], Response::HTTP_OK);
    }
}
