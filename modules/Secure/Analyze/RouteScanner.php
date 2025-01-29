<?php

namespace Modules\Secure\Analyze;

use Illuminate\Routing\Router;
use Modules\Secure\Analyze\Scanners\HttpScanner;
use Modules\Secure\Analyze\Scanners\ProjectRouteScanner;
use Modules\Secure\Analyze\Scanners\RouteActionScanner;
use Modules\Secure\Analyze\Scanners\TestScanner;

class RouteScanner
{
    private Router $router;

    private ScannedRouteCollection $routeCollection;

    /**
     * Create a new route command instance.
     *
     * @param Router $router
     *
     * @return void
     */
    public function __construct(Router $router)
    {
        $this->router = $router;
    }

    public function tests(): static
    {
        $testScanner = new TestScanner($this->routeCollection);

        $this->routeCollection = $testScanner->scan();

        return $this;
    }

    public function scan(): static
    {
        $routeCollection = new ProjectRouteScanner($this->router);

        $this->routeCollection = $routeCollection->all();

        return $this;
    }

    public function arguments(): static
    {
        $actionScanner = new RouteActionScanner();

        $this->routeCollection = $actionScanner->scan($this->routeCollection);

        return $this;
    }

    public function http(): static
    {
        $httpScanner = new HttpScanner();

        $this->routeCollection = $httpScanner->scan($this->routeCollection);

        return $this;
    }

    /**
     * @return ScannedRouteCollection
     */
    public function get(): ScannedRouteCollection
    {
        return $this->routeCollection;
    }

}
