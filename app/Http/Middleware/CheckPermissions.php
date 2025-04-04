<?php

namespace App\Http\Middleware;

use App\Http\ApiResponse;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermissions
{
    /**
     * @param Request $request
     * @param Closure $next
     * @param string  $signature
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $signature): mixed
    {
        $permissions = collect(explode('|', $signature));
        /** @var User $user */
        $user = auth()->user();
        if (!$user->hasAnyPermission($permissions)) {
            return ApiResponse::forbidden('Доступ запрещен');
        }

        return $next($request);
    }
}
