<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

class ReleasedMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf('Заявка №%s выдана! 🔥', $this->bid->number_request);

        $this->introLines = [
            sprintf('Отличные новости! Заявка №%s выдана', $this->bid->number_request)
        ];
    }
}
