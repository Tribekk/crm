<?php

declare(strict_types=1);

namespace App\ActivityEvents;

use App\Models\User;
use App\Models\AgentUser;
use Illuminate\Support\Facades\Auth;

/**
 * Class AgentUserEvent
 *
 * @package App\ActivityEvents
 */
class AgentUserEvent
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
    
    /**
     * @param \App\Models\AgentUser $agent
     */
    public static function show(AgentUser $agent): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($agent)
            ->event('agent-show')
            ->log('Просмотр профиля агента');
    }
}
