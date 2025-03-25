<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\ActivityEvents\UserEvent;
use App\Http\ApiResponse;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use App\Service\Auth\AuthService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * Class ApiAuthController
 */
final class AuthController
{
    /**
     * AuthController constructor.
     *
     * @param AuthService $authService
     */
    public function __construct(
        private AuthService $authService
    )
    {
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

    /**
     * @param LoginRequest $request
     *
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            /** @var User $user */
            $user = Auth::user();
            if ($user->is_blocked) {
                return ApiResponse::badRequest([
                    'message' => 'Пользователь не найден',
                ]);
            }
            UserEvent::auth($user);
            $request->session()->regenerate();

            return ApiResponse::success();
        }

        return ApiResponse::badRequest([
            'message' => 'Неверно указан логин или пароль',
        ]);
    }

    /**
     * Отправить ссылку для сброса пароля
     *
     * @param ForgotPasswordRequest $request
     *
     * @return JsonResponse
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $user = User::where('email', $request->only('email'))->first();
        if ($user && $user->is_blocked) {
            return ApiResponse::badRequest(['message' => __('Невозможно восстановить доступ')]);
        }

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return ApiResponse::success(['message' => __($status)]);
        }

        return ApiResponse::badRequest(['message' => __($status)]);
    }

    /**
     * Сохранение нового пароля
     *
     * @param ResetPasswordRequest $request
     *
     * @return JsonResponse
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $status = Password::reset(
            [
                'email' => $request->email,
                'password' => $request->password,
                'password_confirmation' => $request->passwordConfirmation,
                'token' => $request->token,
            ],
            function ($user, $password) {
                $user->forceFill(
                    [
                        'password' => Hash::make($password),
                    ]
                )->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return ApiResponse::success(['message' => __(Password::PASSWORD_RESET)]);
        }

        return ApiResponse::badRequest(['message' => __($status)]);
    }
}
