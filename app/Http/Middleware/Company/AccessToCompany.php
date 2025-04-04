<?php

namespace App\Http\Middleware\Company;

use App\Http\ApiResponse;
use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use Closure;
use Illuminate\Http\Request;

class AccessToCompany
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
        $company = $this->getCompany($request);
        if (
            !$this->checkLimitTask($user, $company)
            || !$this->checkLimitDepartment($user, $company)
            || !$this->checkLimitMy($user, $company)
        ) {
            return ApiResponse::forbidden('Нет доступа к компании');
        }
        return $next($request);
    }

    private function getCompany(Request $request): CrmCompany
    {
        $company = $request->route('company');
        if (is_string($company)) {
            /** @var CrmCompany $company */
            return CrmCompany::find($company);
        }
        return $company;
    }

    /**
     * @param User    $user
     * @param CrmCompany $company
     *
     * @return bool
     */
    private function checkLimitTask(User $user, CrmCompany $company): bool
    {
        if (!$user->hasAnyPermission('company.limit.task')) {
            return true;
        }
        $taskResponsible = array_merge(
            $company->tasks->pluck('responsible_id')->toArray(),
            $company->dealTasks->pluck('responsible_id')->toArray(),
        );
        return in_array($user->id, $taskResponsible);
    }

    /**
     * @param User    $user
     * @param CrmCompany $company
     *
     * @return bool
     */
    private function checkLimitDepartment(User $user, CrmCompany $company): bool
    {
        if (!$user->hasAnyPermission('company.limit.department')) {
            return true;
        }
        return in_array($company->responsible_user_id, $user->department->users->pluck('id')->toArray());
    }

    /**
     * @param User    $user
     * @param CrmCompany $company
     *
     * @return bool
     */
    private function checkLimitMy(User $user, CrmCompany $company): bool
    {
        if (!$user->hasAnyPermission('company.limit.my')) {
            return true;
        }
        return $company->responsible_user_id === $user->id;
    }
}
