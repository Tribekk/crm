<?php

namespace App\Modules\Crm\ServiceProviders;

use Illuminate\Support\ServiceProvider;

class CrmServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->loadMigrationsFrom([
            __DIR__ . '/../Database/' . DIRECTORY_SEPARATOR . 'Migrations',
        ]);

        $this->loadTranslationsFrom(
            __DIR__ . '/../Lang', 'crm'
        );
        $this->app->register(CrmRouteServiceProvider::class);
        $this->app->register(CrmEventServiceProvider::class);
    }
}
