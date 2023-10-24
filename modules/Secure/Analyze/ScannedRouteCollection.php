<?php

namespace Modules\Secure\Analyze;

use Illuminate\Support\Collection;

/**
 * Class TestedRouteCollection
 *
 * @template TKey of array-key
 * @template TValue of \Modules\Secure\Analyze\ScannedRoute
 *
 * @implements \ArrayAccess<TKey, TValue>
 * @implements \Illuminate\Support\Enumerable<TKey, TValue>
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ScannedRouteCollection extends Collection
{
    /**
     * @return \Modules\Secure\Analyze\ScannedRouteCollection
     */
    public function getTestedRoutes(): ScannedRouteCollection
    {
        return $this->filter(fn(ScannedRoute $route) => isset($route->test) && $route->test->count > 0);
    }
    
    /**
     * @return \Modules\Secure\Analyze\ScannedRouteCollection
     */
    public function getGuestRoutes(): ScannedRouteCollection
    {
        return $this->filter(fn(ScannedRoute $route) => isset($route->validGuestRequest) && $route->validGuestRequest->status === 200);
    }
    
}
