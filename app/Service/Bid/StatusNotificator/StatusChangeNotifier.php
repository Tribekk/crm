<?php

namespace App\Service\Bid\StatusNotificator;

use App\Enums\DelayedNotificationChannelEnum;
use App\Models\Bids\Bid;
use App\Models\DelayedNotification;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Service\Bid\StatusNotificator\DTO\NotificationDTO;
use App\Service\Bid\StatusNotificator\Helpers\NotificationStatusMapper;

class StatusChangeNotifier
{

    public function __construct(
        private Bid $bid,
    )
    {
    }

    public function dispatch(): self
    {
        $list = NotificationStatusMapper::getDelayedNotifications($this->bid->status);

        $this->bid->delayedNotifications()->delete();

        foreach ($list as $notificationDTO) {
            if ($notificationDTO->shouldRunImmediately()) {
                $this->bid->notify(new ChangeBidStatusNotification($this->bid));
            } else {
                $this->createDelayedNotification($notificationDTO);
            }
        }

        return $this;
    }

    private function createDelayedNotification(NotificationDTO $dto): void
    {
        /** @var DelayedNotification $delayedNotification */
        $delayedNotification = $this->bid->delayedNotifications()->make();
        $delayedNotification->notifiable_status = $this->bid->status;
        $delayedNotification->threshold = $dto->threshold;
        $delayedNotification->threshold_in_minutes = $dto->threshold->toMinutes();
        $delayedNotification->channels = collect($dto->channels)->map(fn(DelayedNotificationChannelEnum $channel) => $channel->getValue());
        $delayedNotification->repeatable = $dto->repeatable;
        $delayedNotification->next_send_at = now()->addMinutes($dto->threshold->toMinutes());
        $delayedNotification->save();
    }

}
