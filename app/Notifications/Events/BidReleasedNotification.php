<?php

namespace App\Notifications\Events;

use App\Models\Bids\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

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
     * @return array|string
     */
    public function via($notifiable)
    {
        //$telegram = $this->bid->user->botByType('telegram', 'client');
        $channel = ['database', 'fcm'];
        /*if ($telegram !== null) {
            $channel [] = 'toTgAssistant';
        }*/
        if ($this->bid->user->receive_email && $this->bid->user->notification_settings['new_message']) {
            $channel [] = 'mail';
        }
        return $channel;
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return null|\Illuminate\Notifications\Messages\MailMessage
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function toMail(mixed $notifiable): ?MailMessage
    {
        if ($this->bid->user->receive_email && $this->bid->user->notification_settings['new_message']) {
            $uuid = \Ramsey\Uuid\Uuid::uuid7();
            $url = config('app.front_url') . '/bids/' . $this->bid->id . '?utm_source=e-mail&utm_medium=pochta&utm_campaign=site&utm_content=button&utm_term=bid.released&mailUUid=' . $uuid;

            return (new MailMessage())
                ->subject('Заявка ' . $this->bid->number_request)
                ->line('Поздравляем! Заявка ' . $this->bid->number_request . ' была выдана.')
                ->with(['mailUUid' => $uuid])
                ->action('Открыть заявку', $url)
                ->metadata('X-MAILER-STATS-SUBJECT-ID', $this->bid->id)
                ->metadata('X-MAILER-STATS-SUBJECT-CLASS', Bid::class)
                ->metadata('X-MAILER-STATS-MAIL-CLASS', $this::class);
        }
        return null;
    }

    /**
     * Представление уведомления массивом для БД
     *
     * @param mixed $notifiable
     *
     * @return array
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function toArray(mixed $notifiable): array
    {
        $url = $this->getUrl();

        return [
            'title' => 'Заявка ' . $this->bid->number_request,
            'message' => 'Поздравляем! Заявка ' . $this->bid->number_request . ' была выдана.',
            'action' => $url,
            'object' => 'bid',
            'type' => 'released',
        ];
    }

    /**
     *
     * @param mixed $notifiable
     *
     * @return array
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function toTgBotAssistant(mixed $notifiable): array
    {
        $url = $this->getUrl();

        return [
            'message' => 'Поздравляем!🎉' . PHP_EOL . 'Заявка *' . $this->bid->number_request . '* была выдана.',
            'action' => [
                'type' => 'link',
                'text' => 'Открыть',
                'url' => $url,
            ],
            'meta' => [
                'notifyType' => 'BID_RELEASED',
            ],
        ];
    }

    /**
     * @param mixed $notifiable
     *
     * @return null|FirebaseMessage
     */
    public function toFcm(mixed $notifiable): ?FirebaseMessage
    {
        FirebaseMessage::new();
        if (!empty($this->bid->user->devices)) {
            return FirebaseMessage::new()
                ->setNotification(
                    BidReleasedFirebaseNotification::make(
                        $this->bid->number_request
                    )
                )
                ->setDevices($this->bid->user->devices)
                ->setData(
                    [
                        'type' => 'bid',
                        'meta' => json_encode(['bidId' => $this->bid->id,]),
                    ]
                );
        }
        return null;
    }

}
