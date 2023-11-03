<?php

namespace App\Notifications\Events;

use App\Models\Bid;
use Illuminate\Bus\Queueable;
use App\Enums\BidStatusTitleEnum;
use Illuminate\Support\HtmlString;
use Illuminate\Notifications\Notification;
use App\Channels\Firebase\FirebaseMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Notifications\Traits\MailConfigable;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\Contracts\CanHaveMailConfig;
use App\Notifications\Events\Firebase\NewMessageInBidFirebaseNotification;

/**
 * Class NewMessageInChatNotification
 *
 * @package App\Notifications
 */
class NewMessageInChatNotification extends Notification implements ShouldQueue, CanHaveMailConfig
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
     * @param string          $message
     */
    public function __construct(Bid $bid, string $message)
    {
        $this->bid = $bid;
        $this->message = $message;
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
            
            $message = sprintf(
                'Заявка %s, %s, ИНН %s, %s₽ - получено новое сообщение',
                $this->bid->number_request,
                $this->bid->principal->short_name,
                $this->bid->principal->inn,
                number_format($this->bid->exec_sum, 2, ', ', ' '),
            );
            
            return (new MailMessage())
                ->subject($message)
                ->line($message)
                ->with(new HtmlString('<blockquote>' . $this->message . '</blockquote>'))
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
     */
    public function toArray(mixed $notifiable): array
    {
        $url = $this->getUrl();
        return [
            'title' => 'Заявка ' . $this->bid->number_request,
            'message' => 'По заявке ' . $this->bid->number_request . ' новое сообщение от банка.',
            'action' => $url,
            'object' => 'bid',
            'type' => 'message',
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
                    NewMessageInBidFirebaseNotification::make($this->bid->number_request)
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
            'message' => 'По заявке *' . $this->bid->number_request . '* новое сообщение от банка: ' . PHP_EOL . PHP_EOL .
                '_' . strip_tags($this->message) . '_',
            'action' => [
                    'type' => 'link',
                    'text' => 'Открыть',
                    'url' => $url,
            ],
            'meta' => [
                'notifyType' => 'BID_NEW_MESSAGE',
            ],
        ];
    }
}
