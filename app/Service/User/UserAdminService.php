<?php

declare(strict_types=1);

namespace App\Service\User;

use App\Enums\UserTypeEnum;
use App\Models\User;
use App\Service\User\DTO\CreateAdminUser;
use App\Service\User\DTO\CreateUser;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Spatie\Permission\Models\Role;

/**
 * Class UserAdminService
 *
 * @package App\Service\User
 */
class UserAdminService
{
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
        $dto->type = UserTypeEnum::TYPE_EMPLOYEE;
        $user = $userService->create($dto);

        $user->syncRoles($data->roles);

        return $user;
    }

    /**
     * Отправить уведомление всем администраторам
     *
     * @param $notification
     *
     * @return void
     */
    public static function notify($notification): void
    {
        Role::findByName('Администратор +', 'web')->users->each(function (User $user) use ($notification) {
            $user->notify($notification);
        });
        Role::findByName('Администратор', 'web')->users->each(function (User $user) use ($notification) {
            $user->notify($notification);
        });
    }
}
