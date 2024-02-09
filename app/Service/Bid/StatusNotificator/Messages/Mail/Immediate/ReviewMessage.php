<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

class ReviewMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf('Заявка №%s рассматривается', $this->bid->number_request);
        $this->introLines = [
            sprintf(
                'Ваша заявка №%s взята в рассмотрение',
                $this->bid->number_request
            )
        ];
    }
}
