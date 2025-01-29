<?php

namespace Modules\BidLogger;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Modules\BidLogger\Middleware\BidLogMiddleware;

/**
 * Class ServiceProvider
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ServiceProvider extends BaseServiceProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app['router']->pushMiddlewareToGroup('bid-log', BidLogMiddleware::class);

        BidListenerService::listen();
    }

}
