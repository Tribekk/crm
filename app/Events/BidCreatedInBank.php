<?php

namespace App\Events;

use App\Models\Bids\Bid;
use Carbon\Carbon;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Событие - заявка создана в банке
 */
class BidCreatedInBank
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        public Bid $bid,
        public Carbon $bankCreatedAt,
    )
    {
    }
}
