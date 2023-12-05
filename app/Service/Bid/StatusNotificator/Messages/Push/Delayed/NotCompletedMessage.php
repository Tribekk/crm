<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push\Delayed;

use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;
use App\Models\DelayedNotification;

class NotCompletedMessage extends BaseMessage
{
    public function __construct(
        private DelayedNotification $delayedNotification,
    )
    {
        /** @var Bid $bid */
        $bid = $this->delayedNotification->notifiable;

        parent::__construct($bid);

        $this->title = 'Определитесь с выбором Банка';
        $this->message = sprintf('Заполните заявку %d сейчас, чтобы быстро и выгодно получить гарантию 🤑', $bid->id);
    }
}
