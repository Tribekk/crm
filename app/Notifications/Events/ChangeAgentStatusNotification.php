<?php

namespace App\Notifications\Events;

use App\Models\AgentUser;
use Illuminate\Bus\Queueable;
use App\Enums\AgentStatusEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class ChangeAgentStatusNotification
 *
 * @package App\Notifications
 */
class ChangeAgentStatusNotification extends Notification implements ShouldQueue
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
    public function via($notifiable): array|string
    {
        return ['mail'];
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
        $notify = (new MailMessage())
            ->subject('Изменения профиля');
        if ($this->agent->status === AgentStatusEnum::WAITING()->getValue()) {
            $notify->line('Ваши документы успешно подписаны и направлены на согласование. После успешного рассмотрения документов Ваш статус изменится. Уведомление вы получите на свой адрес электронной почты');
        }
        if ($this->agent->status === AgentStatusEnum::ACTIVE()->getValue()) {
            $notify->line('Вы успешно прошли проверку и теперь можете создавать заявки в личном кабинете');
            $notify->action('На портал', config('app.front_url'));
        }

        return $notify;
    }
}
