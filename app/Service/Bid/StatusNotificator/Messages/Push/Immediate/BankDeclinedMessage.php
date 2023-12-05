<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push\Immediate;

use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;

class BankDeclinedMessage extends BaseMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->title = sprintf('Заявка %s отклонена ❌', $this->bid->number_request);
        $this->message = 'Выберем другой банк?';
    }
}
