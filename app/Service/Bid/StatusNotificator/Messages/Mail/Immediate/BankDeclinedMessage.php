<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

class BankDeclinedMessage extends BidMailMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->subject = sprintf('Отказ по заявке %s', $this->bid->number_request);

        $this->introLines = [
            sprintf('К огромному сожалению, Ваша заявка %s отклонена.', $this->bid->number_request),
            'Но мы решим любую проблему. Попробуем индивидуальное рассмотрение?'
        ];

        $this->outroLines = ['Менеджер YoFin поможет подобрать самый подходящий продукт и самые выгодные условия!'];
    }
}
