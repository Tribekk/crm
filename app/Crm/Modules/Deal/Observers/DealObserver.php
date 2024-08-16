<?php

namespace App\Crm\Modules\Deal\Observers;

use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Deal\Events\DealCreated;
use App\Crm\Modules\Deal\Events\DealUpdated;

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
