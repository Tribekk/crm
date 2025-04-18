<?php

namespace App\Http\Middleware\Contact;

use App\Http\ApiResponse;
use App\Models\Contact;
use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmEntity;
use Closure;
use Illuminate\Http\Request;

class AccessToContact
{
    /**
     * @param Request $request
     * @param Closure $next
     * @param string  $signature
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ?string $signature = null): mixed
    {
        /** @var User $user */
        $user = auth()->user();
        $contact = $this->getContact($request);
        if (!$user->hasPermissionTo('company.read.contact') && $contact->owner_id !== $user->id) {
            return ApiResponse::forbidden('Нет доступа к контакту');
        }
        if ($signature === 'write' && !is_null($contact->owner_id) && $contact->owner_id !== $user->id) {
            return ApiResponse::forbidden('Нет доступа на изменение контакта');
        }
        if ($contact->contactable instanceof CrmEntity) {
            $company = CrmCompany::where('entity_id', $contact->contactable_id)->first();
            if (
                !$company
                || !$this->checkLimitTask($user, $company)
                || !$this->checkLimitDepartment($user, $company)
                || !$this->checkLimitMy($user, $company)
            ) {
                return ApiResponse::forbidden('Нет доступа к контакту');
            }
        }

        return $next($request);
    }

    private function getContact(Request $request): Contact
    {
        $contact = $request->route('contact');
        if (is_string($contact)) {
            /** @var CrmCompany $company */
            return Contact::find($contact);
        }
        return $contact;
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
