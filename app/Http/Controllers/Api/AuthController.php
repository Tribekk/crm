<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\ActivityEvents\UserEvent;
use App\Http\ApiResponse;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

/**
 * Class ApiAuthController
 */
final class AuthController
{
    /**
     * @param LoginRequest $request
     *
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            UserEvent::auth(Auth::user());

            $request->session()->regenerate();

            return ApiResponse::success();
        }

        return ApiResponse::badRequest([
            'message' => 'Не верный логин или пароль',
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function logOut(): JsonResponse
    {
        UserEvent::logout(Auth::user());

        Auth::guard('web')->logout();

        return ApiResponse::success();
    }
}
