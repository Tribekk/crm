<?php

namespace App\Crm\Modules\Bid\Observers;

use App\Crm\Models\CrmDealBidStatus;
use App\Crm\Modules\Bid\Events\BidStatusCreated;

class BidStatusObserver
{
    public function created(CrmDealBidStatus $status): void
    {
        if ($status->hasEvent(BidStatusCreated::class)) {
            event($status->pullEvent(BidStatusCreated::class));
        }
    }
}
