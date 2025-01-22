<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/bids.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/users.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/agents.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/acts.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/guest.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/api.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/directories.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/session.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/project.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api')
                ->group(base_path('routes/api/admin.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api/v1')
                ->group(base_path('routes/api/file-cloud.php'));

            Route::middleware(['api', 'auth.check'])
                ->prefix('api/v1')
                ->group(base_path('routes/api/analytics.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * @return void
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', static function (Request $request) {
            return Limit::perMinute(app()->isProduction() ? 60 : PHP_INT_MAX)->by($request->user()?->id ?: $request->ip());
        });
    }
}
