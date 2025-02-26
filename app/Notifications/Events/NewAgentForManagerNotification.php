<?php

namespace App\Notifications\Events;

use App\Models\User\AgentUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

/**
 * Class NewAgentForManagerNotification
 *
 * @package App\Notifications
 */
class NewAgentForManagerNotification extends Notification implements ShouldQueue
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
            'title' => 'Закреплен новый агент',
            'message' => 'За вами закреплен новый агент ' . $this->agent->entity->short_name,
            'action' => $this->getURL(),
            'object' => 'agent',
            'type' => 'change-manager',
            'meta' => [
                'agentId' => $this->agent->id,
            ]
        ];
    }

    /**
     * Ссылка
     *
     * @return string
     */
    private function getURL(): string
    {
        return '/agents/' . $this->agent->id . '/profile';
    }
}
