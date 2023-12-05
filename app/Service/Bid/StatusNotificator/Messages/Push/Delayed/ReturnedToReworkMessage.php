<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push\Delayed;

use App\Enums\DelayedNotificationThresholdEnum;
use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;
use App\Models\DelayedNotification;
use RuntimeException;

class ReturnedToReworkMessage extends BaseMessage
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

        if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_2())) {
            $this->title = sprintf('Заявка %s Банк запрашивает документы', $this->bid->number_request);
            $this->message = 'Вернитесь к заявке и отработайте запрос от банка';
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_6())) {
            $this->title = sprintf('%s Ускорьте рассмотрение заявки', $this->bid->number_request);
            $this->message = 'Отработайте запрос от банка и получите выгодное КВ!';
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_24()) || $this->threshold->equals(DelayedNotificationThresholdEnum::DAYS_3())) {
            $this->title = sprintf('Заявка %s Упс, кажется у нас проблемы 😬', $this->bid->number_request);
            $this->message = 'Банк запрашивает документы, дайте им всё, что просят!';
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::DAYS_9())) {
            $this->title = sprintf('Отработайте Заявку %s', $this->bid->number_request);
            $this->message = 'Если вы не отработаете заявку в течении 24 часов ваша заявка автоматиески получит статус неактуально';
        } else {
            throw new RuntimeException(
                sprintf('Заявка %d. Недопустимый интервал %s', $this->bid->id, $this->threshold->getValue())
            );
        }
    }
}
