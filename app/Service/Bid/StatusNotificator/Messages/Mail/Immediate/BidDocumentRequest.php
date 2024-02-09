<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;

/**
 * Class BidDocumentRequest
 *
 * @package App\Service\Bid\StatusNotificator\Messages\Mail\Immediate
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidDocumentRequest extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf(
            'Новый запрос на загрузку документа для заявки №%s',
            $this->bid->number_request,
        );

        $this->introLines = [
            sprintf(
                'Необходимо загрузить документ в заявку №%s',
                $this->bid->number_request,
            ),
            $attr['title'] ?? ''
        ];
    }
}
