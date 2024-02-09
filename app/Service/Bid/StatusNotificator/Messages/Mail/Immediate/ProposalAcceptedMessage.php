<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

/**
 * Class ProposalAcceptedMessage
 *
 * @package App\Service\Bid\StatusNotificator\Messages\Mail\Immediate
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ProposalAcceptedMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf('Заявка №%s принята 🎉', $this->bid->number_request);

        $this->introLines = [
            sprintf('Предложение по заявке №%s было принято', $this->bid->number_request),
        ];
    }
}
