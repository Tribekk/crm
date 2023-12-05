<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push\Immediate;

use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;

class PassedToBankMessage extends BaseMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->title = sprintf('Заявка %s в Банке', $this->bid->number_request);
        $this->message = 'Банк работает с вашей заявкой. Ждем ответ!';
    }
}
