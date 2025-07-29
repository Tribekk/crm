<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\UpdateNotificationsRequest;
use App\Http\Requests\Auth\UpdateRequest;
use App\Http\Requests\User\ToggleWidgetRequest;
use App\Models\User;
use App\Service\User\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        $user->email = $request->email;
        $user->timezone = $request->input('timezone');
        $user->save();
        return ApiResponse::success();
    }

    /**
     * Настройка уведомлений
     *
     * @param UpdateNotificationsRequest $request
     *
     * @return JsonResponse
     */
    public function notifications(UpdateNotificationsRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->notifications = $request->notifications;
        $user->save();
        return ApiResponse::success();
    }
}
