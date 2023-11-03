<?php

namespace App\Notifications\Events;


use App\Models\Bids\Bid;
use App\Service\Bid\Notification\NotificationStatusesAdapter;
use App\Service\Bid\StatusNotificator\Factories\Immediate\MailMessageFactory;
use App\Service\Bid\StatusNotificator\Factories\Immediate\PushMessageFactory;
use Illuminate\Bus\Queueable;
use App\Enums\BidStatusTitleEnum;
use Illuminate\Support\Facades\Log;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ReflectionException;

/**
 * Class ChangeStatusNotification
 *
 * @package App\Notifications
 */
class ChangeBidStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var Bid
     */
    protected Bid $bid;

    /**
     * ChangeStatusNotification constructor.
     *
     * @param \App\Models\Bid $bid
     */
    public function __construct(Bid $bid)
    {
        $this->bid = $bid;
    }

    /**
     * @param mixed $notifiable
     *
     * @return array|string
     * @throws ClassNotFoundException
     * @throws ReflectionException
     */
    public function via($notifiable): array|string
    {
        $channel = ['database', 'mail'];


        return $channel;
    }


    /**
     * Build the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return MailMessage
     * @throws ClassNotFoundException
     * @throws ReflectionException
     */
    public function toMail(mixed $notifiable): MailMessage
    {
        return $this->getMailMessage() ?? new MailMessage();
    }

    /**
     * Представление уведомления массивом для БД
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function toArray(mixed $notifiable): array
    {
        $bidStatus = BidStatusTitleEnum::STATUS_MAP[$this->bid->status];
        return [
            'title' => 'Заявка ' . $this->bid->number_request,
            'message' => 'Заявка ' . $this->bid->number_request . ' переведена в статус ' . $bidStatus,
            'object' => 'bid',
            'type' => 'status',
            'meta' => ['bidId' => $this->bid->id,],
        ];
    }


    /**
     * @return bool
     * @throws ClassNotFoundException
     * @throws ReflectionException
     */
    protected function isMailChannelAvailable(): bool
    {
        $rawStatuses = $this->bid->user->notification_settings['statuses'] ?? [];
        $processedStatuses = (new NotificationStatusesAdapter($rawStatuses))->apply();

        Log::debug(
            sprintf('Заявка %d. Проверяем возможность отправки письма', $this->bid->id) . PHP_EOL,
            [
                'rawStatuses' => $rawStatuses, 'processedStatuses' => $processedStatuses, 'enabled' => $this->bid->user->receive_email,
                'status' => $this->bid->status, 'hasMailMessage' => $this->getMailMessage() !== null,
            ]
        );

        if ($this->getMailMessage() === null) {
            return false;
        }

        return $this->bid->user->receive_email && in_array($this->bid->status, $processedStatuses);
    }


    /**
     * @return MailMessage|null
     * @throws ClassNotFoundException
     * @throws ReflectionException
     */
    protected function getMailMessage(): ?MailMessage
    {
        return (new MailMessageFactory($this->bid))->get();
    }

    protected function getPushMessage(): ?BaseMessage
    {
        return (new PushMessageFactory($this->bid))->get();
    }
}
