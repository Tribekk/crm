<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push\Immediate;

use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;

class ProposalSentMessage extends BaseMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->title = sprintf('Ура! Заявка %s одобрена!🎉', $this->bid->number_request);
        $this->message = 'Осталась пара шагов до получения КВ!';
    }
}
