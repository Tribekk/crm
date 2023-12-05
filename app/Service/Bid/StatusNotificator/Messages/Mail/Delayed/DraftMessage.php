<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Delayed;

use App\Models\Bids\Bid;
use App\Models\DelayedNotification;
use App\Notifications\Mail\BidMailMessage;

class DraftMessage extends BidMailMessage
{
    public function __construct(
        private DelayedNotification $delayedNotification,
    )
    {
        /** @var Bid $bid */
        $bid = $this->delayedNotification->notifiable;

        parent::__construct($bid);

        $this->subject = sprintf('Заполните данные заявки %s', $this->bid->number_request);

        $this->introLines = [
            sprintf(
                'Ваша заявка %s в статусе "Черновик". После завершения оформления и подписания ссылки, документы сразу отправятся в банк',
                $this->bid->number_request
            ),
            'С уважением, YoFin'
        ];

        $this->outroLines = ['Проверить актуальность данных, отредактировать заявку или внести новые данные можно здесь:'];
    }
}
