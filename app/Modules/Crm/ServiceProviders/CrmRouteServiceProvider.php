<?php

namespace App\Modules\Crm\ServiceProviders;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;

class CrmRouteServiceProvider extends RouteServiceProvider
{
    public function boot(): void
    {
        $this->routes(function () {
            Route::prefix('api/crm/v1')
                ->middleware(['api', 'auth.check'])
                ->group(base_path('app/Modules/Crm/Routes/v1/api.php'));
        });
    }
}
