<?php

declare(strict_types=1);

namespace App\ActivityEvents;

use Illuminate\Support\Facades\Auth;

/**
 * Class AccessDeniedEventLogger
 *
 * @package App\ActivityEvents
 */
class AccessDeniedEventLogger
{
    
    /**
     * @param $model
     */
    public static function log($model): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($model)
            ->withProperty('route', request()->getRequestUri())
            ->event('access-denied')
            ->log('Попытка обратиться к запрещенному ресурсу');
    }
    
    /**
     */
    public static function route(): void
    {
        activity()
            ->causedBy(Auth::user())
            ->withProperty('route', request()->getRequestUri())
            ->event('access-denied')
            ->log('Попытка обратиться к запрещенному ресурсу');
    }
    
}
