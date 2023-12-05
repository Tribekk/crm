<?php

namespace App\Events;

use App\Models\Bids\Bid;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BidChangeStatusEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Bid $bid;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Bid $bid)
    {
        $this->bid = $bid;
    }

}
