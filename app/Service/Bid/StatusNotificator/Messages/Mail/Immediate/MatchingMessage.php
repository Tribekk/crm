<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

/**
 * Class ClientDeclinedMessage
 *
 * @package App\Service\Bid\StatusNotificator\Messages\Mail\Immediate
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class MatchingMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf('Клиент направил проект на согласование №%s', $this->bid->number_request);

        $this->introLines = [
            sprintf('Клиент просит согласовать проект и предложение по заявке №%s', $this->bid->number_request),
        ];
    }
}
