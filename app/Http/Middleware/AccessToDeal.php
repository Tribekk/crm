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
            return ApiResponse::forbidden();
        }
        /** @var User $user */
        $user = auth()->user();
        if ($user->hasAnyPermission('deal.accessOnlyMyTask')) {
            $dealId = $request->route('deal');
            /** @var CrmDeal $deal */
            $deal = CrmDeal::find($dealId);
            $taskResponsible = $deal->tasks->pluck('responsible_id')->toArray();
            if (!in_array($user->id, $taskResponsible)) {
                return ApiResponse::forbidden();
            }
        }
        return $next($request);
    }
}
