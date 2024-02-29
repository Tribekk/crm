<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

/**
 * Class ProposalPreparationMessage
 *
 * @package App\Service\Bid\StatusNotificator\Messages\Mail\Immediate
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ProposalPreparationMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf('Подготовка условий по заявке №%s', $this->bid->number_request);
        $this->introLines = [
            sprintf(
                'Менеджер начал подготовку условий по заявке №%s',
                $this->bid->number_request
            )
        ];
    }
}
