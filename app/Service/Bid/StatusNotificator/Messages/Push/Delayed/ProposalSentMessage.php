<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push\Delayed;

use App\Enums\DelayedNotificationThresholdEnum;
use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;
use App\Models\DelayedNotification;
use RuntimeException;

class ProposalSentMessage extends BaseMessage
{
    private DelayedNotificationThresholdEnum $threshold;

    public function __construct(
        private DelayedNotification $delayedNotification,
    )
    {
        /** @var Bid $bid */
        $bid = $this->delayedNotification->notifiable;
        $this->threshold = $this->delayedNotification->threshold;

        parent::__construct($bid);

        if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_6())) {
            $this->title = sprintf('Заявка %s одобрена!🎉', $this->bid->number_request);
            $this->message = 'Не упускайте выгоду, ждем оплату комиссии клиентом';
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_24())) {
            $this->title = sprintf('Положительный ответ по заявке %s ✅', $this->bid->number_request);
            $this->message = 'Не упускайте деньги, можем сделать скидку';
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::DAYS_3())) {
            $this->title = sprintf('Заявка %s Одобрена, подпишите у клиента', $this->bid->number_request);
            $this->message = 'Ознакомьтесь с документами и подпишите заявку у клиента';
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::DAYS_9())) {
            $this->title = sprintf('У вас 24 часа Заявка %s', $this->bid->number_request);
            $this->message = 'Оплатите и выдайте заявку';
        } else {
            throw new RuntimeException(
                sprintf('Заявка %d. Недопустимый интервал %s', $this->bid->id, $this->threshold->getValue())
            );
        }
    }
}
