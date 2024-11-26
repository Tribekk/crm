<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\ApiResponse;
use App\Http\Resources\User\UserTokenResources;
use App\Http\Resources\User\UserTokenShortResources;
use App\Models\User;
use Illuminate\Http\JsonResponse;

/**
 * Class UserAccessController
 *
 * @package App\Http\Controllers\Api\Users
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
final class UserAccessController
{
    private const TOKEN_NAME = 'api';

    /**
     * Получить информацию о ключе
     *
     * @param User $user
     *
     * @return JsonResponse
     */
    public function get(User $user): JsonResponse
    {
        return ApiResponse::success(
            UserTokenShortResources::make($user->tokens()->where('name', self::TOKEN_NAME)->first())
        );
    }

    /**
     * Создать/пересоздать ключ
     *
     * @param User $user
     *
     * @return JsonResponse
     */
    public function store(User $user): JsonResponse
    {
        $user->tokens()->where('name', self::TOKEN_NAME)->delete();
        $token = $user->createToken(self::TOKEN_NAME);
        return ApiResponse::success(UserTokenResources::make($token));
    }

    /**
     * Удалить ключ
     *
     * @param User $user
     *
     * @return JsonResponse
     */
    public function delete(User $user): JsonResponse
    {
        $user->tokens()->where('name', self::TOKEN_NAME)->delete();
        return ApiResponse::success();
    }
}
