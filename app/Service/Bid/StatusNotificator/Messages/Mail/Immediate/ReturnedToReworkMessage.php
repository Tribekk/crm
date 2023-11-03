<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bid;
use App\Notifications\Mail\BidMailMessage;

class ReturnedToReworkMessage extends BidMailMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->subject = sprintf('Заявка %s Комментарий от Банка', $this->bid->number_request);
        
        $this->introLines = [
            sprintf('По Вашей заявке %s получено сообщение от Банка.', $this->bid->number_request),
            $this->bid->extended->bank_comment
        ];
    }
}
