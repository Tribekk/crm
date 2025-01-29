<?php

declare(strict_types=1);

namespace App\Service\Auth;

use App\Enums\UserTypeEnum;
use App\Http\Dto\Entity\CreateEntityDto;
use App\Models\Entity\EntityUser;
use App\Models\User;
use App\Service\Agent\AgentService;
use App\Service\Auth\DTO\RegisterDTO;
use App\Service\Entity\EntityService;
use App\Service\User\DTO\CreateUser;
use App\Service\User\UserService;
use ClassTransformer\ClassTransformer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Class AuthService
 * Сервис Автор
 *
 * @package App\Service\Auth
 */
class AuthService
{

    public function getAuthHash(User $user)
    {
        $hash = Str::random(16);
        Cache::put($hash, $user->id, now()->addHours(2));
        return $hash;
    }

    public function validateAuthHash($hash)
    {
        return Cache::has($hash);
    }

    public function getUserIdByHash($hash)
    {
        $userId = Cache::get($hash);
        $this->invalidateAuthHash($hash);
        return $userId;
    }

    public function invalidateAuthHash($hash)
    {
        return Cache::forget($hash);
    }

    /**
     * @param RegisterDTO $data
     *
     * @return User
     * @throws Throwable
     */
    public function register(RegisterDTO $data): User
    {
        $user = null;
        DB::transaction(
            function () use ($data, &$user) {
                $userService = new UserService();
                $dto = ClassTransformer::transform(CreateUser::class, $data);

                $entityDto = ClassTransformer::transform(CreateEntityDto::class, $data);
                if ($data->type === UserTypeEnum::TYPE_AGENT()->getValue()) {
                    $user = $userService->create($dto);
                    $entity = (new EntityService())->create($entityDto);

                    $agentService = new AgentService();
                    $agentService->create(['user_id' => $user->id, 'entity_id' => $entity->id, 'fio' => $data->fio,]);
                } elseif ($data->type === UserTypeEnum::TYPE_ENTITY) {
                    $user = $userService->create($dto);
                    $entity = (new EntityService())->create($entityDto);

                    EntityUser::create(['user_id' => $user->id, 'entity_id' => $entity->id,]);
                }

                if ($user === null) {
                    throw new RuntimeException('Не удалось создать пользователя');
                }

            }
        );
        return $user;
    }

}
