<?php

namespace Modules\Monitoring;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as BaseRouteServiceProvider;

/**
 * Class RouteServiceProvider
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class RouteServiceProvider extends BaseRouteServiceProvider
{
    /**
     * @return void
     */
    public function map(): void
    {
        Route::middleware(['api'])
            ->group(__DIR__ . '/routes/api.php');
    }
}

