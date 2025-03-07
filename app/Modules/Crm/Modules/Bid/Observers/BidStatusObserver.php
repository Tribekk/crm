<?php

namespace App\Modules\Crm\Modules\Bid\Observers;

use App\Modules\Crm\Models\CrmDealBidStatus;
use App\Modules\Crm\Modules\Bid\Events\BidStatusCreated;

class BidStatusObserver
{
    public function created(CrmDealBidStatus $status): void
    {
        if ($status->hasEvent(BidStatusCreated::class)) {
            event($status->pullEvent(BidStatusCreated::class));
        }
    }
}
