<?php

namespace Modules\Monitoring;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as BaseRouteServiceProvider;
use Illuminate\Support\Facades\Route;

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

