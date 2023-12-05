<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

class PassedToBankMessage extends BidMailMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->subject = sprintf('Заявка %s направлена в Банк', $this->bid->number_request);
        $this->introLines = [
            sprintf(
                'Ваша заявка %s направлена в Банк. Все действия будут происходить на стороне банка, а мы будем ждать положительный ответ',
                $this->bid->number_request
            )
        ];
    }
}
