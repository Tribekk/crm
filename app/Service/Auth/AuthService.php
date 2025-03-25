<?php

declare(strict_types=1);

namespace App\Service\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Class AuthService
 * Сервис Автор
 *
 * @package App\Service\Auth
 */
class AuthService
{
    public function getAuthHash(User $user): string
    {
        $hash = Str::random(16);
        Cache::put($hash, $user->id, now()->addHours(2));
        return $hash;
    }

    public function getUserIdByHash($hash)
    {
        $userId = Cache::get($hash);
        $this->invalidateAuthHash($hash);
        return $userId;
    }

    public function invalidateAuthHash($hash): bool
    {
        return Cache::forget($hash);
    }
}
