<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push\Immediate;

use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;

class ReturnedToReworkMessage extends BaseMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->title = sprintf('Заявка %s комментарий от Банка', $this->bid->number_request);
        $this->message = $this->bid->extended->bank_comment ?? 'Перейдите в зявку для просмотра комментария';
    }
}
