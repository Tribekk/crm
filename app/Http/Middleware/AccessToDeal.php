<?php

namespace App\Http\Middleware;

use App\Crm\Models\CrmDeal;
use App\Http\ApiResponse;
use App\Models\User;
use App\Modules\Tasks\Models\Task;
use Closure;
use Illuminate\Http\Request;

class AccessToDeal
{
    /**
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (!auth()->check()) {
            ApiResponse::forbidden('Пользователь не авторизован');
        }
        /** @var User $user */
        $user = auth()->user();
        if ($user->hasAnyPermission('deal.accessOnlyMyTask')) {
            $deal = $request->route('deal');
            if (is_string($deal)) {
                /** @var CrmDeal $deal */
                $deal = CrmDeal::find($deal);
            }
            $taskResponsible = $deal->tasks->pluck('responsible_id')->toArray();
            if (!in_array($user->id, $taskResponsible)) {
                return ApiResponse::forbidden('Нет доступа к сделке');
            }
        }
        return $next($request);
    }
}
