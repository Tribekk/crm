<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

class ProposalSentMessage extends BidMailMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->subject = sprintf('Заявка %s одобрена🎉', $this->bid->number_request);

        $this->introLines = [
            sprintf('Отличные новости! Заявка %s одобрена', $this->bid->number_request),
            'Осталось согласовать комиссию, ознакомиться с документами и подписать заявку у клиента.'
        ];
    }
}
