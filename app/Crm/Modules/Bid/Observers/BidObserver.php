<?php

namespace App\Crm\Modules\Bid\Observers;

use App\Crm\Models\CrmDealBid;
use App\Crm\Modules\Bid\Events\BidCreated;

class BidObserver
{
    public function created(CrmDealBid $bid): void
    {
        if ($bid->hasEvent(BidCreated::class)) {
            event($bid->pullEvent(BidCreated::class));
        }
    }
}
