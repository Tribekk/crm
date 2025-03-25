<?php

declare(strict_types=1);

namespace App\Service\User;

use App\Models\User;
use App\Service\User\DTO\CreateAdminUser;
use App\Service\User\DTO\CreateUser;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;

/**
 * Class UserAdminService
 *
 * @package App\Service\User
 */
class UserAdminService
{
    /**
     * Отправить уведомление всем администраторам
     *
     * @param $notification
     *
     * @return void
     */
    public static function notify($notification): void
    {
    }

    /**
     * Создать пользователя администратора
     *
     * @param CreateAdminUser $data
     *
     * @return User
     *
     * @throws ClassNotFoundException
     */
    public function create(CreateAdminUser $data): User
    {
        $userService = new UserService();
        $dto = ClassTransformer::transform(CreateUser::class, $data);
        $user = $userService->create($dto);
        $user->syncRoles($data->roles);
        return $user;
    }
}
