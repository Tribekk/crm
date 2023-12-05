<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

class ReviewMessage extends BidMailMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->subject = sprintf('Заявка %s рассматривается Банком', $this->bid->number_request);
        $this->introLines = [
            sprintf(
                'Ваша заявка %s отправлена на рассмотрение в банк. Все действия будут происходить на стороне банка, а мы будем ждать положительный ответ!',
                $this->bid->number_request
            )
        ];
    }
}
