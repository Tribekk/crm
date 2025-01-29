<?php

namespace Modules\Secure\Analyze;

use ArrayAccess;
use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;

/**
 * Class TestedRouteCollection
 *
 * @template TKey of array-key
 * @template TValue of ScannedRoute
 *
 * @implements ArrayAccess<TKey, TValue>
 * @implements Enumerable<TKey, TValue>
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ScannedRouteCollection extends Collection
{
    /**
     * @return ScannedRouteCollection
     */
    public function getTestedRoutes(): ScannedRouteCollection
    {
        return $this->filter(fn(ScannedRoute $route) => isset($route->test) && $route->test->count > 0);
    }

    /**
     * @return ScannedRouteCollection
     */
    public function getGuestRoutes(): ScannedRouteCollection
    {
        return $this->filter(fn(ScannedRoute $route) => isset($route->validGuestRequest) && $route->validGuestRequest->status === 200);
    }

}
