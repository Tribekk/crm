<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Class ClientProcessMiddleware
 */
final class ClientProcessMiddleware
{

    /**
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $rps = 10): mixed
    {
        $clientProcessUuid = $request->headers->get('client-process-uuid');
        if ($clientProcessUuid !== null && !defined('CLIENT_PROCESS_UUID')) {
            define('CLIENT_PROCESS_UUID', $clientProcessUuid);
            Log::withContext([
                'client-process-uuid' => CLIENT_PROCESS_UUID,
            ]);

        }
        return $next($request);
    }
}
