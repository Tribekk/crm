<?php

declare(strict_types=1);

namespace App\ActivityEvents;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Service\HttpUserAgent\Facades\HttpUserAgent;

/**
 * Class UserEvent
 *
 * @package App\ActivityEvents
 */
class UserEvent
{
    /**
     * @param \App\Models\User $user
     */
    public static function getAuthLinkEvent(User $user): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->event('users-auth-link')
            ->log('Получение ссылки на авторизацию');
    }

    public static function blockedEvent(User $user): void
    {
        $log = $user->is_blocked ? 'Блокировка пользователя' : 'Разблокирование пользователя';
        $event = $user->is_blocked ? 'blocked-user' : 'unblocked-user';

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->event($event)
            ->log($log);
    }

    /**
     * @param \App\Models\User $user
     */
    public static function auth(User $user): void
    {
        activity()
            ->causedBy($user)
            ->event('user-auth')
            ->log('Авторизация');
    }

    /**
     * @param \App\Models\User $user
     */
    public static function connectTelegramClient(User $user): void
    {
        activity()
            ->causedBy($user)
            ->event('connect-telegram-client')
            ->log('Подключение телеграм бота');
    }

    public static function disconnectTelegramClient(User $user): void
    {
        activity()
            ->causedBy($user)
            ->event('disconnect-telegram-client')
            ->log('Отключение телеграм бота');
    }

    /**
     * @param \App\Models\User $user
     */
    public static function logout(User $user): void
    {
        activity()
            ->causedBy($user)
            ->event('user-auth')
            ->log('Разавторизация');
    }

    /**
     * @param                       $email
     * @param                       $password
     * @param null|\App\Models\User $user
     */
    public static function authFailed($email, $password, User $user = null): void
    {
        activity()
            ->causedBy($user)
            ->withProperties(
                [
                    'email' => $email,
                    'credentials' => Crypt::encrypt(
                        [
                            'email' => $email,
                            'password' => $password,
                        ]
                    ),
                    'IP' => HttpUserAgent::getIp(),
                    'Device' => HttpUserAgent::getDeviceType(),
                    'Browser' => HttpUserAgent::getBrowser(),
                    'OS' => HttpUserAgent::getOs(),
                ]
            )
            ->event('auth-failed')
            ->log('Неудачная попытка входа');
    }
}
