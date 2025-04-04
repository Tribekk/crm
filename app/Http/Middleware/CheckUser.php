<?php

namespace App\Http\Middleware;

use App\Http\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUser
{

    /**
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (auth()->check() && auth()->user()->is_blocked) {
            Auth::guard('web')->logout();
            return ApiResponse::forbidden('Пользователь заблокирован');
        }
        return $next($request);
    }

    /**
     * @return string|null
     */
    protected function checkAuth(): ?string
    {
        if (!auth()->check()) {
            Auth::guard('web')->logout();
            return 'Пользователь не авторизован';
        }
        if (auth()->check() && auth()->user()->is_blocked) {
            Auth::guard('web')->logout();
            return 'Пользователь заблокирован';
        }
        return null;
    }
}
