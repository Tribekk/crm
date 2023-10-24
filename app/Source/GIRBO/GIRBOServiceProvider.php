<?php

namespace App\Source\GIRBO;

use Illuminate\Support\ServiceProvider;

class GIRBOServiceProvider extends ServiceProvider
{
    /**
     * GIRBOServiceProvider
     */
    public function register()
    {
        $this->app->singleton(
            GIRBOFacade::class,
            function () {
                return new GIRBOSource();
            }
        );
    }
}
