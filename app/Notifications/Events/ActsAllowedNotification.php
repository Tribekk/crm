<?php

namespace App\Notifications\Events;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ActsAllowedNotification extends Notification implements ShouldQueue
{
    use Queueable;
    
    public string $month;
    
    /**
     * Create a notification instance.
     *
     * @param string $month
     *
     * @return void
     */
    public function __construct(string $month)
    {
        $this->month = $month;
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
        return ['database'];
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
            'title' => 'Акты за ' . $this->month . ' открыты!',
            'message' => 'Вы уже можете ознакомится с актами за ' . $this->month . ' и подписать.',
            'object' => 'act',
            'type' => 'act-available',
            'meta' => [
                'month' => $this->month,
            ],
        ];
    }


}
