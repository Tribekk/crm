<?php

namespace Modules\Secure\Analyze\Scanners;

use Closure;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Illuminate\Support\Collection;
use Modules\Secure\Analyze\ScannedRoute;
use Modules\Secure\Analyze\ScannedRouteCollection;
use ReflectionClass;
use ReflectionException;
use ReflectionFunction;
use RuntimeException;
use function str_contains;
use function str_starts_with;

/**
 * Class ProjectRouteScanner
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ProjectRouteScanner
{
    /**
     * The router instance.
     *
     * @var Router
     */
    protected $router;

    /**
     * @param Router $router
     */
    public function __construct(Router $router)
    {
        $this->router = $router;
    }

    /**
     * @return ScannedRouteCollection
     */
    public function all(): ScannedRouteCollection
    {
        $this->router->flushMiddlewareGroups();

        if (!$this->router->getRoutes()->count()) {
            throw new RuntimeException("Your application doesn't have any routes.");
        }

        if (empty($routes = $this->getRoutes())) {
            throw new RuntimeException("Your application doesn't have any routes matching the given criteria.");
        }
        return new ScannedRouteCollection($routes);
    }

    /**
     * Compile the routes into a displayable format.
     *
     * @return Collection
     */
    protected function getRoutes(): Collection
    {
        return collect($this->router->getRoutes())
            ->map(fn($route) => $this->transformRoute($route))
            ->filter(fn($route) => !$route->vendor)
            ->filter();
    }

    /**
     * @param Route $route
     *
     * @return ScannedRoute
     */
    protected function transformRoute(Route $route): ScannedRoute
    {
        return new ScannedRoute(
            domain: $route->domain(),
            methods: $route->methods(),
            uri: $route->uri(),
            name: $route->getName(),
            actionMethod: ltrim($route->getActionName(), '\\'),
            middlewares: $this->getMiddleware($route),
            vendor: $this->isVendorRoute($route),
        );
    }

    /**
     * Get the middleware for the route.
     *
     * @param Route $route
     *
     * @return Collection
     */
    protected function getMiddleware($route)
    {
        return collect($this->router->gatherRouteMiddleware($route))
            ->map(function ($middleware) {
                return $middleware instanceof Closure ? 'Closure' : $middleware;
            });
    }

    /**
     * Determine if the route has been defined outside the application.
     *
     * @param Route $route
     *
     * @return bool
     * @throws ReflectionException
     */
    protected function isVendorRoute(Route $route)
    {
        if ($route->action['uses'] instanceof Closure) {
            $path = (new ReflectionFunction($route->action['uses']))
                ->getFileName();
        } elseif (
            is_string($route->action['uses']) &&
            str_contains($route->action['uses'], 'SerializableClosure')
        ) {
            return false;
        } elseif (is_string($route->action['uses'])) {
            if ($this->isFrameworkController($route)) {
                return false;
            }

            $path = (new ReflectionClass($route->getControllerClass()))
                ->getFileName();
        } else {
            return false;
        }

        return str_starts_with($path, base_path('vendor'));
    }

    /**
     * Determine if the route uses a framework controller.
     *
     * @param Route $route
     *
     * @return bool
     */
    protected function isFrameworkController(Route $route)
    {
        return in_array($route->getControllerClass(), [
            '\Illuminate\Routing\RedirectController',
            '\Illuminate\Routing\ViewController',
        ], true);
    }
}
