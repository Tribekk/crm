<?php

namespace App\Modules\Crm\Modules\Base\Observers;

use App\Modules\Crm\Models\CrmEntity;
use App\Modules\Crm\Modules\Deal\Events\CompanyUpdated;

class CrmEntityObserver
{
    public function updated(CrmEntity $entity): void
    {
        if ($entity->hasEvent(CompanyUpdated::class)) {
            event($entity->pullEvent(CompanyUpdated::class));
        }
    }
}
