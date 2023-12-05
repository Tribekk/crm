<?php

namespace Modules\Profiler;

use Illuminate\Support\Facades\Route;
use Modules\Profiler\Service\Profiler;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Support\ServiceProvider as IlluminateServiceProvider;

/**
 * Class ServiceProvider
 *
 * @package Modules\Profiler;
 */
class ServiceProvider extends IlluminateServiceProvider
{
    
    /**
     * Perform post-registration booting of services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->makeResources();

        $this->app['view']->addNamespace('profiler', __DIR__ . '/resources/views');

        $this->mergeConfigFrom(__DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'profiler.php', 'profiler');

        /*$factory = app(ViewFactory::class);
        $factory->addNamespace('profiler', __DIR__ . '/resources/views');*/
        //dd($factory);

        Route::middleware([])
            ->group(__DIR__ . '/routes/web.php');
        
        if ($this->app->runningInConsole() || $this->app->environment('testing')) {
            return;
        }
        
        $this->app->singleton(Profiler::class, function ($app) {
            return new Profiler($app);
        });
        $this->app->make(Profiler::class)->boot();
    }
    
    /**
     * @return void
     */
    public function makeResources(): void
    {
        if (!file_exists(base_path() . '/public/profiler')) {
            mkdir(base_path() . '/public/profiler', 0755);
        }
        if (!file_exists(base_path() . '/public/profiler/css')) {
            mkdir(base_path() . '/public/profiler/css', 0755);
        }
        if (!file_exists(base_path() . '/public/profiler/js')) {
            mkdir(base_path() . '/public/profiler/js', 0755);
        }
        
        copy(__DIR__ . '/front/dist/css/app.css', base_path() . '/public/profiler/css/main.css');
        copy(__DIR__ . '/front/dist/js/chunk-vendors.js', base_path() . '/public/profiler/js/chunk-vendors.js');
        copy(__DIR__ . '/front/dist/js/app.js', base_path() . '/public/profiler/js/app.js');
    }
}
