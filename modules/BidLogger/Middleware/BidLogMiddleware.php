<?php

declare(strict_types=1);

namespace Modules\BidLogger\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\BidLogger\BidLog;

/**
 * Class BidLogMiddleware
 */
final class BidLogMiddleware
{

    /**
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $myRequestId = $request->bid->id ?? $request->bidId ?? $request->id ?? null;

        if (! defined('BID_PROCESS')) {
            define('BID_PROCESS', $myRequestId);
        }

        BidLog::logRequest($myRequestId, $request);

        return $next($request);
    }
}
