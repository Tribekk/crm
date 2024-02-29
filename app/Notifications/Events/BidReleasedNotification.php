<?php

namespace App\Notifications\Events;

use App\Enums\UserTypeEnum;
use App\Models\Bids\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Class BidReleasedNotification
 *
 * @package App\Notifications
 */
class BidReleasedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var Bid
     */
    private Bid $bid;

    /** @var string $message Текст сообщения */
    private string $message;

    /**
     * ChangeStatusNotification constructor.
     *
     * @param Bid $bid
     */
    public function __construct(Bid $bid)
    {
        $this->bid = $bid;
    }

    /**
     * Get the notification's channels.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function via($notifiable)
    {
        $channel = ['database'];
        return $channel;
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
        return [
            'title' => 'Заявка ' . $this->bid->number_request,
            'message' => 'Поздравляем! Заявка ' . $this->bid->number_request . ' была выдана.',
            'action' => $this->getURL($notifiable),
            'object' => 'bid',
            'type' => 'released',
        ];
    }

    /**
     * Ссылка
     *
     * @param mixed $notifiable
     *
     * @return string
     */
    private function getURL(mixed $notifiable): string
    {
        $role = UserTypeEnum::from($notifiable->type);
        return $role->equals(UserTypeEnum::TYPE_EMPLOYEE())
            ? '/manager/bids/' . $this->bid->id . '/questionnaire'
            : '/bids/' . $this->bid->id . '/questionnaire';
    }
}
