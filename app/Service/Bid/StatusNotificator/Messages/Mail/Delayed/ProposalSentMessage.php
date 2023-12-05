<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Delayed;

use App\Enums\DelayedNotificationThresholdEnum;
use App\Models\Bids\Bid;
use App\Models\DelayedNotification;
use App\Notifications\Mail\BidMailMessage;

class ProposalSentMessage extends BidMailMessage
{
    private DelayedNotificationThresholdEnum $threshold;

    public function __construct(
        protected DelayedNotification $delayedNotification
    )
    {
        /** @var Bid $bid */
        $bid = $this->delayedNotification->notifiable;
        $this->threshold = $this->delayedNotification->threshold;

        parent::__construct($bid);

        if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_6())) {
            $this->subject = sprintf('Мы уже готовы выплатить КВ по заявке %s', $this->bid->number_request);
            $this->introLines = [
                sprintf('У нас хорошая новость: ваша заявка %s одобрена.', $this->bid->number_request),
                'Если вам нужна скидка за счет банка, можете запросить скидку у куратора!'
            ];
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_24())) {
            $this->subject = sprintf('Положительный ответ по заявке %s', $this->bid->number_request);
            $this->introLines = [
                sprintf('Рады сообщить, что заявка %s одобрена!', $this->bid->number_request),
                'Подпишите документы у клиента и получите заслуженное вознаграждение!',
            ];
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::DAYS_3())) {
            $this->subject = sprintf('Заявка %s уже одобрена', $this->bid->number_request);
            $this->introLines = [
                sprintf('Ваша заявка %s одобрена. Ура!', $this->bid->number_request),
                'Вам доступны YFC-коины – скорректируйте стоимость за счет кэшбека на платформе! Скидка произойдет за счет банка, вы не потеряете выгоду.',
            ];
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::DAYS_29())) {
            $this->subject = sprintf('Заявка %s уже одобрена, у вас 24 часа', $this->bid->number_request);
            $this->introLines = [
                sprintf('Ваша заявка %s одобрена.', $this->bid->number_request),
                sprintf('Если в течение 24 часов завка %s не будет оплачена и выдана клиенту, то она автоматически получит статус "Неактуально"', $this->bid->number_request),
            ];
        } else {
            throw new \RuntimeException(
                sprintf('Заявка %d. Недопустимый интервал %s', $this->bid->id, $this->threshold->getValue())
            );
        }
    }
}
