<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

class ReturnedToReworkMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf('Необходима доработка по заявке №%s', $this->bid->number_request);

        $this->introLines = [
            sprintf('Заявка №%s направлена менеджером в доработку', $this->bid->number_request),
            sprintf('Причина доработки: %s', $this->bid->extended->bank_comment),
        ];
    }
}
