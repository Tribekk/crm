<?php

namespace App\Modules\Crm\Modules\Bid\Observers;

use App\Modules\Crm\Models\CrmDealBid;
use App\Modules\Crm\Modules\Bid\Events\BidCreated;

class BidObserver
{
    public function created(CrmDealBid $bid): void
    {
        if ($bid->hasEvent(BidCreated::class)) {
            event($bid->pullEvent(BidCreated::class));
        }
    }
}
