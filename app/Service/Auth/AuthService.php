<?php

declare(strict_types=1);

namespace App\Service\Auth;

use App\Models\User;
use App\Enums\UserTypeEnum;
use Illuminate\Support\Str;
use App\Service\User\DTO\CreateUser;
use Illuminate\Support\Facades\Cache;
use App\Enums\AgentSubUserAccessTypeEnum;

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

    public function invalidateAuthHash($hash)
    {
        return Cache::forget($hash);
    }

    public function getUserIdByHash($hash)
    {
        $userId = Cache::get($hash);
        $this->invalidateAuthHash($hash);

        return $userId;
    }
}
