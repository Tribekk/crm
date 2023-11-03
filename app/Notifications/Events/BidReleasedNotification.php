<?php

namespace App\Notifications\Events;

use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Channels\Firebase\FirebaseMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Notifications\Traits\MailConfigable;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\Contracts\CanHaveMailConfig;
use App\Notifications\Events\Firebase\BidReleasedFirebaseNotification;

/**
 * Class BidReleasedNotification
 *
 * @package App\Notifications
 */
class BidReleasedNotification extends Notification implements ShouldQueue, CanHaveMailConfig
{
    use Queueable, MailConfigable;
    
    /**
     * @var \App\Models\Bid
     */
    private Bid $bid;
    
    /** @var string $message Текст сообщения */
    private string $message;
    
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
     * Get the notification's channels.
     *
     * @param mixed $notifiable
     *
     * @return array|string
     */
    public function via($notifiable)
    {
        $telegram = $this->bid->user->botByType('telegram', 'client');
        $channel = ['database', 'fcm'];
        if ($telegram !== null) {
            $channel [] = 'toTgAssistant';
        }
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
            $url = $this->getUrl();
            
            return (new MailMessage())
                ->subject('Заявка ' . $this->bid->number_request)
                ->line('Поздравляем! Заявка ' . $this->bid->number_request . ' была выдана.')
                ->action('Открыть заявку', $url);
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
