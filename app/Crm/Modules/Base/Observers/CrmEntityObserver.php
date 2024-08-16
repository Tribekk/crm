<?php

namespace App\Crm\Modules\Base\Observers;

use App\Crm\Models\CrmEntity;
use App\Crm\Modules\Deal\Events\CompanyUpdated;

class CrmEntityObserver
{
    public function updated(CrmEntity $entity): void
    {
        if ($entity->hasEvent(CompanyUpdated::class)) {
            event($entity->pullEvent(CompanyUpdated::class));
        }
    }
}
