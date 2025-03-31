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
     * @param         $permissions
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $permissions): mixed
    {
        if (!auth()->check()) {
            Auth::guard('web')->logout();
            return ApiResponse::forbidden('Пользователь не авторизован');
        }
        if (auth()->check() && auth()->user()->is_blocked) {
            Auth::guard('web')->logout();
            return ApiResponse::forbidden('Пользователь заблокирован');
        }

        $permissions = collect(explode('|', $permissions));
        /** @var User $user */
        $user = auth()->user();
        if (!$user->hasAnyPermission($permissions)) {
            Auth::guard('web')->logout();
            return ApiResponse::forbidden('Доступ запрещен');
        }

        return $next($request);
    }
}
