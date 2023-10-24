<?php

declare(strict_types=1);

namespace App\Service\User;

use App\Models\User;
use App\Models\AdminUser;
use App\Enums\UserTypeEnum;
use App\Service\User\DTO\CreateUser;
use ClassTransformer\ClassTransformer;
use App\Service\User\DTO\CreateAdminUser;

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
     * @param \App\Service\User\DTO\CreateAdminUser $data
     *
     * @return \App\Models\User
     *
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function create(CreateAdminUser $data): User
    {
        $userService = new UserService();
        $dto = ClassTransformer::transform(CreateUser::class, $data);
        $dto->type = UserTypeEnum::TYPE_EMPLOYEE;
        $user = $userService->create($dto);

        AdminUser::firstOrCreate(['user_id' => $user->id]);
        $user->syncRoles($data->roles);

        return $user;
    }
}
