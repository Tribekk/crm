<?php

namespace App\Notifications\Events;

use App\Models\User;
use App\Models\AgentUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class ChangeAgentDataNotification
 *
 * @package App\Notifications\Events
 */
class ChangeAgentDataNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /** @var AgentUser */
    private AgentUser $agent;

    /**
     * ChangeAgentDataNotification constructor.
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
     * @return array
     */
    public function via($notifiable)
    {
        if ($notifiable->receive_email && isset($notifiable->notification_settings['agent_changed_data']) && $notifiable->notification_settings['agent_changed_data']) {
            return ['database', 'mail'];
        }
        return ['database'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return MailMessage
     */
    public function toMail(mixed $notifiable): MailMessage
    {
        $url = config('app.url') . '/agents/' . $this->agent->id . '/profile';
        $notify = (new MailMessage())
            ->subject('Изменение данных агента');
        $notify->line('У агента ' . $this->agent->entity->full_name . ' изменились личные данные.');
        $notify->action('Открыть профиль', $url);

        return $notify;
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
            'title' => 'Изменение данных агента',
            'message' => 'У агента ' . $this->agent->entity->full_name . ' изменились личные данные.',
            'action' => $this->getURL(config('app.url') . '/app'),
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
}
