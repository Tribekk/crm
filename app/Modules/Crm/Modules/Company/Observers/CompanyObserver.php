<?php

namespace App\Modules\Crm\Modules\Company\Observers;

use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Modules\Deal\Events\CompanyCreated;
use App\Modules\Crm\Modules\Deal\Events\CompanyUpdated;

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
