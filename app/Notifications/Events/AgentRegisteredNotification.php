<?php

namespace App\Notifications\Events;

use App\Models\User\AgentUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class AgentRegisteredNotification
 *
 * Регистрация нового агента
 *
 * @package App\Notifications\Events
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AgentRegisteredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /** @var AgentUser */
    private AgentUser $agent;

    /**
     * ChangeStatusNotification constructor.
     *
     * @param AgentUser $agentUser
     */
    public function __construct(AgentUser $agentUser)
    {
        $this->agent = $agentUser;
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
        return ['mail', 'database'];
    }

    /**
     * Определите, нужно ли отправлять уведомление.
     *
     * @param mixed  $notifiable
     * @param string $channel
     *
     * @return bool
     */
    public function shouldSend(mixed $notifiable, string $channel): bool
    {
        return match ($channel) {
            'mail' => $this->shouldSendMail($notifiable),
            default => true,
        };
    }

    /**
     * Определите, нужно ли отправлять уведомление: Email
     *
     * @param mixed $notifiable
     *
     * @return bool
     */
    private function shouldSendMail(mixed $notifiable): bool
    {
        if (!($notifiable->receive_email ?? false)) {
            return false;
        }
        return $notifiable->notification_settings['agent_registered'] ?? false;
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
            'title' => 'Зарегистрирован новый агент',
            'message' => 'В системе был зарегистрирован агент ' . $this->agent->entity->short_name,
            'action' => $this->getURL(),
            'object' => 'agent',
            'type' => 'agent_changed_data',
            'meta' => [
                'agentId' => $this->agent->id,
            ],
        ];
    }

    /**
     * Ссылка
     *
     * @param string|null $url
     *
     * @return string
     */
    private function getURL(?string $url = null): string
    {
        return ($url ?? '') . "/agents/{$this->agent->id}/profile";
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return null|MailMessage
     */
    public function toMail(mixed $notifiable): ?MailMessage
    {
        return (new MailMessage)
            ->subject(sprintf('Зарегистрирован новый агент: %s', $this->agent->fio))
            ->greeting(sprintf('Зарегистрирован новый агент: %s', $this->agent->fio))
            ->line('В системе зарегистрирован новый агент')
            ->action('Подробнее', $this->getURL(config('app.url') . '/app'));
    }
}
