<?php

namespace App\Http\Middleware\Deal;

use App\Http\ApiResponse;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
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
        /** @var User $user */
        $user = auth()->user();
        $deal = $this->getDeal($request);
        if (
            !$this->checkLimitTask($user, $deal)
            || !$this->checkLimitDepartment($user, $deal)
            || !$this->checkLimitMy($user, $deal)
        ) {
            return ApiResponse::forbidden('Нет доступа к сделке');
        }
        return $next($request);
    }

    private function getDeal(Request $request): CrmDeal
    {
        $deal = $request->route('deal');
        if (is_string($deal)) {
            /** @var CrmDeal $deal */
            $deal = CrmDeal::find($deal);
        }
        return $deal;
    }

    /**
     * @param User    $user
     * @param CrmDeal $deal
     *
     * @return bool
     */
    private function checkLimitTask(User $user, CrmDeal $deal): bool
    {
        if (!$user->hasAnyPermission('deal.limit.task')) {
            return true;
        }
        $taskResponsible = $deal->tasks->pluck('responsible_id')->toArray();
        return in_array($user->id, $taskResponsible);
    }

    /**
     * @param User    $user
     * @param CrmDeal $deal
     *
     * @return bool
     */
    private function checkLimitDepartment(User $user, CrmDeal $deal): bool
    {
        if (!$user->hasAnyPermission('deal.limit.department')) {
            return true;
        }
        return in_array($deal->responsible_user_id, $user->department->users->pluck('id')->toArray());
    }

    /**
     * @param User    $user
     * @param CrmDeal $deal
     *
     * @return bool
     */
    private function checkLimitMy(User $user, CrmDeal $deal): bool
    {
        if (!$user->hasAnyPermission('deal.limit.my')) {
            return true;
        }
        return $deal->responsible_user_id === $user->id;
    }
}
