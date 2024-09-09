<?php

namespace App\Modules\Tasks\ServiceProvider;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    public function register(): void
    {
        $this->app->register(AuthServiceProvider::class);
        $this->app->register(EventServiceProvider::class);

        $this->loadTranslationsFrom(
            __DIR__ . '/../Lang', 'tasks'
        );
    }
}
