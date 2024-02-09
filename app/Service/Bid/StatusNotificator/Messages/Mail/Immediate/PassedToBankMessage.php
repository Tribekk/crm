<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

class PassedToBankMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf('Заявка №%s направлена менеджеру', $this->bid->number_request);

        if ($this->bid->user->agent->manager ?? null) {
            $this->introLines = [
                sprintf(
                    'Заявка №%s направлена менеджеру:',
                    $this->bid->number_request
                ),
                $this->bid->user->agent->manager->fio
            ];
        } else {
            $this->introLines = [
                sprintf(
                    'Заявка №%s направлена на рассмотрение',
                    $this->bid->number_request
                ),
                'Внимание! Менеджер для заявки не определен'
            ];
        }

    }
}
