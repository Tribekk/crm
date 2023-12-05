<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push\Immediate;

use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;

class ReviewMessage extends BaseMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->title = sprintf('Заявка %s рассматривается Банком', $this->bid->number_request);
        $this->message = 'Ждём решение от сотрудников банка. Сразу сообщим ответ 🤞';
    }
}
