<?php

namespace App\Http\Controllers\Api;

use App\Helper\FileHelper;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\UpdateRequest;
use App\Http\Requests\Auth\UploadRequest;
use App\Http\Requests\User\ToggleWidgetRequest;
use App\Models\User;
use App\Service\User\UserService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use function event;

/**
 * Class AuthUserController
 *
 * @package App\Http\Controllers
 */
class AuthUserController extends Controller
{
    /**
     * UserController constructor.
     *
     * @param UserService $userService
     */
    public function __construct(
        private UserService $userService
    )
    {
    }

    /**
     * @param ToggleWidgetRequest $request
     *
     * @return JsonResponse
     */
    public function toggleWidget(ToggleWidgetRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->userService->toggleWidget($user, $request->widget);
        return ApiResponse::success($user->refresh()->widgets->map(fn(User\UserWidget $widget) => [
            'name' => $widget->widget,
            'size' => $widget->size,
        ]));
    }

    /**
     * Смена пароля
     *
     * @param ChangePasswordRequest $request
     *
     * @return JsonResponse
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $user->password = Hash::make($request->input('newPassword'));
        $user->save();

        return ApiResponse::success();
    }

    /**
     * Подтверждение введенного пароля
     *
     * @return JsonResponse
     */
    public function confirmPassword(): JsonResponse
    {
        if (Hash::check(request()->password, Auth::user()->password)) {
            return ApiResponse::success(['success' => true]);
        }
        return ApiResponse::badRequest(['success' => false]);
    }

    /**
     * Смена данных пользователя
     *
     * @param UpdateRequest $request
     *
     * @return JsonResponse
     */
    public function update(UpdateRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $user->last_name = $request->lastName;
        $user->first_name = $request->firstName;
        $user->middle_name = $request->middleName;
        $user->fio = $request->lastName . ' ' . $request->firstName . ' ' . $request->middleName;
        $user->gender = $request->gender;
        $user->email = $request->email;
        $user->timezone = $request->input('timezone');
        $user->save();

        return ApiResponse::success();
    }

    /**
     * Загрузить аватар пользователя
     *
     * @param UploadRequest $request
     *
     * @return JsonResponse
     * @throws FileNotFoundException
     */
    public function upload(UploadRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $file = $request->file;
        $path = "users/{$user->id}/" . FileHelper::generateBasenameWithStamp($user->id . '.' . $file->extension());

        Storage::disk('local')->put($path, $file->get());

        $user->logo = $path;
        $user->save();

        return ApiResponse::success();
    }

    /**
     * Удалить аватар пользователя
     *
     * @param UploadRequest $request
     *
     * @return JsonResponse
     */
    public function removeImage(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (Storage::disk('local')->exists($user->logo)) {
            Storage::disk('local')->delete($user->logo);
        }

        $user->logo = null;
        $user->save();

        return ApiResponse::success();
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
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return ApiResponse::success(['status' => __($status)]);
        }

        return ApiResponse::badRequest(['email' => __($status)]);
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
            return ApiResponse::success(['status' => __($status)]);
        }

        return ApiResponse::badRequest(['email' => __($status)]);
    }
}
