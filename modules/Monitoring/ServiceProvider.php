<?php

namespace Modules\Monitoring;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Modules\Monitoring\Commands\CheckStatusCommand;
use Modules\Monitoring\Commands\WatchCheckStatusCommand;

class ServiceProvider extends BaseServiceProvider
{
    /**
     * @return void
     */
    public function register()
    {
        $this->registerCommands();
        $this->app->register(RouteServiceProvider::class);
    }


    /**
     * @return void
     */
    public function registerCommands()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                CheckStatusCommand::class,
                WatchCheckStatusCommand::class,
            ]);
        }
    }
}
