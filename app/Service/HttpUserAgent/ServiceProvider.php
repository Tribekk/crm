<?php

namespace App\Service\HttpUserAgent;

use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\DeferrableProvider;
use App\Service\HttpUserAgent\Facades\HttpUserAgent;
use App\Service\HttpUserAgent\Fakes\HttpUserAgentFake;
use Illuminate\Support\ServiceProvider as SupportServiceProvider;

class ServiceProvider extends SupportServiceProvider implements DeferrableProvider
{
    /**
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(
            HttpUserAgent::class,
            function () {
                if (app()->environment('testing')) {
                    return new HttpUserAgentFake();
                }
                return new UserAgent();
            }
        );
    }
    
    /**
     * @return array
     */
    public function provides(): array
    {
        return [HttpUserAgent::class];
    }
}
