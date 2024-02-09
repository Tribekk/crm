<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

class BankDeclinedMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf('Отказ по заявке №%s ❌', $this->bid->number_request);

        $this->introLines = [
            sprintf('Заявка №%s отклонена', $this->bid->number_request),
        ];
    }
}
