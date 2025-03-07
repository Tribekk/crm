<?php

namespace App\Modules\Crm\Modules\Deal\Observers;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Events\DealCreated;
use App\Modules\Crm\Modules\Deal\Events\DealUpdated;

class DealObserver
{
    public function created(CrmDeal $deal): void
    {
        if ($deal->hasEvent(DealCreated::class)) {
            event($deal->pullEvent(DealCreated::class));
        }
    }

    public function updated(CrmDeal $deal): void
    {
        if ($deal->hasEvent(DealUpdated::class)) {
            event($deal->pullEvent(DealUpdated::class));
        }
    }
}
