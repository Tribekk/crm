<?php

namespace App\Modules\Crm\Modules\Deal\Observers;

use App\Modules\Crm\Models\CrmDealCommission;
use App\Modules\Crm\Modules\Deal\Events\DealCommissionUpdated;

class DealCommissionObserver
{
    public function updated(CrmDealCommission $commission): void
    {
        if ($commission->hasEvent(DealCommissionUpdated::class)) {
            event($commission->pullEvent(DealCommissionUpdated::class));
        }
    }
}
