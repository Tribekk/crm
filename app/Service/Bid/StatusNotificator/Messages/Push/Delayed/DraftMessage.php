<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push\Delayed;

use App\Models\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;
use App\Models\DelayedNotification;

class DraftMessage extends BaseMessage
{
    public function __construct(
        private DelayedNotification $delayedNotification,
    )
    {
        /** @var Bid $bid */
        $bid = $this->delayedNotification->notifiable;
        
        parent::__construct($bid);

        $this->title = sprintf('Заявка %s', $this->bid->number_request);
        $this->message = 'Заявка статусе «Черновик». Подпишите документы, и она моментально отправится в банк.';
    }
}
