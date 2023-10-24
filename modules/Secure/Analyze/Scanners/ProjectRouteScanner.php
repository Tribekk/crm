<?php

namespace Modules\Secure\Analyze\Scanners;

use ReflectionClass;
use RuntimeException;
use ReflectionFunction;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Illuminate\Support\Collection;
use Modules\Secure\Analyze\ScannedRoute;
use Modules\Secure\Analyze\ScannedRouteCollection;

use function \str_contains;
use function \str_starts_with;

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
     * @var \Illuminate\Routing\Router
     */
    protected $router;
    
    /**
     * @param \Illuminate\Routing\Router $router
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
     * @return \Illuminate\Support\Collection
     */
    protected function getRoutes(): Collection
    {
        return collect($this->router->getRoutes())
            ->map(fn($route) => $this->transformRoute($route))
            ->filter(fn($route) => !$route->vendor)
            ->filter();
    }
    
    /**
     * @param \Illuminate\Routing\Route $route
     *
     * @return \Modules\Secure\Analyze\ScannedRoute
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
     * @param \Illuminate\Routing\Route $route
     *
     * @return \Illuminate\Support\Collection
     */
    protected function getMiddleware($route)
    {
        return collect($this->router->gatherRouteMiddleware($route))
            ->map(function ($middleware) {
                return $middleware instanceof \Closure ? 'Closure' : $middleware;
            });
    }
    
    /**
     * Determine if the route has been defined outside the application.
     *
     * @param \Illuminate\Routing\Route $route
     *
     * @return bool
     * @throws \ReflectionException
     */
    protected function isVendorRoute(Route $route)
    {
        if ($route->action['uses'] instanceof \Closure) {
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
     * @param \Illuminate\Routing\Route $route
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
