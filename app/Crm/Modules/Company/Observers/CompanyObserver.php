<?php

namespace App\Crm\Modules\Company\Observers;

use App\Crm\Models\CrmCompany;
use App\Crm\Modules\Deal\Events\CompanyCreated;
use App\Crm\Modules\Deal\Events\CompanyUpdated;

class CompanyObserver
{
    public function created(CrmCompany $company): void
    {
        if ($company->hasEvent(CompanyCreated::class)) {
            event($company->pullEvent(CompanyCreated::class));
        }
    }

    public function updated(CrmCompany $company): void
    {
        if ($company->hasEvent(CompanyUpdated::class)) {
            event($company->pullEvent(CompanyUpdated::class));
        }
    }
}
