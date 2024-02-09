<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;
use Illuminate\Support\HtmlString;

/**
 * Class ChatMessage
 *
 * @package App\Service\Bid\StatusNotificator\Messages\Mail\Immediate
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ChatMessage extends BidMailMessage
{
    public function __construct(Bid $bid, array $attr = [])
    {
        parent::__construct($bid, $attr);

        $this->subject = sprintf(
            'Получено новое сообщение по заявке №%s',
            $this->bid->number_request,
        );

        $this->introLines = [
            sprintf(
                'Получено новое сообщение по заявке №%s',
                $this->bid->number_request,
            ),
        ];

        if ($attr['message'] ?? null) {
            $this->with(new HtmlString('<blockquote>' . $attr['message'] . '</blockquote>'));
        }
    }
}
