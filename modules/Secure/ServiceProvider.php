<?php

namespace Modules\Secure;

use Modules\Secure\Commands\RouteScannerCommand;

class ServiceProvider extends \Illuminate\Support\ServiceProvider
{
    /**
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'scanner.php', 'scanner');
        
        $this->registerCommands();
    }
    
    /**
     * @return void
     */
    public function registerCommands()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                RouteScannerCommand::class,
            ]);
        }
    }
}
