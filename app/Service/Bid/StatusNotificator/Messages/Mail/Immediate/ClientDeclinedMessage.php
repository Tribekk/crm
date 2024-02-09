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
class ClientDeclinedMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf('Клиент отказался от заявки №%s ❌', $this->bid->number_request);

        $this->introLines = [
            sprintf('Клиент отказался от дальнейшей работы с заявкой №%s', $this->bid->number_request),
        ];
    }
}
