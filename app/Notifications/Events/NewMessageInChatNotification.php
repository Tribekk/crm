<?php

namespace App\Notifications\Events;

use App\Enums\UserTypeEnum;
use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ChatMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Class NewMessageInChatNotification
 *
 * @package App\Notifications
 */
class NewMessageInChatNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var Bid
     */
    protected Bid $bid;

    /** @var string $message Текст сообщения */
    private string $message;

    protected array $attr = [];

    /**
     * ChangeStatusNotification constructor.
     *
     * @param Bid    $bid
     * @param string $message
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
     * @return array
     */
    public function via(mixed $notifiable)
    {
        $channel = ['database', 'mail'];
        if ($this->bid->user->receive_email && $this->bid->user->notification_settings['new_message']) {
            $channel [] = 'mail';
        }
        return $channel;
    }

    /**
     * Определите, нужно ли отправлять уведомление.
     *
     * @param  mixed $notifiable
     * @param string $channel
     *
     * @return bool
     */
    public function shouldSend(mixed $notifiable, string $channel): bool
    {
        return match ($channel) {
            'database' => $this->shouldSendDatabase($notifiable),
            'mail' => $this->shouldSendMail($notifiable),
            default => false,
        };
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
        $message = sprintf(
            'Получено новое сообщение по заявке №%s',
            $this->bid->number_request,
        );
        $this->prepareData($notifiable);
        return new ChatMessage($this->bid, $this->attr);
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
        $role = UserTypeEnum::from($notifiable->type);
        $url = $role->equals(UserTypeEnum::TYPE_EMPLOYEE())
            ? config('app.url') . '/app/manager/bids/' . $this->bid->id
            : config('app.url') . '/app/bids/' . $this->bid->id;
        return [
            'title' => 'Заявка ' . $this->bid->number_request,
            'message' => 'По заявке ' . $this->bid->number_request . ' новое сообщение от банка.',
            'action' => $url,
            'object' => 'bid',
            'type' => 'message',
        ];
    }

    /**
     * Подготовить данные для отправки email
     *
     * @param mixed $notifiable
     *
     * @return void
     */
    private function prepareData(mixed $notifiable): void
    {
        $role = UserTypeEnum::from($notifiable->type);
        if ($role->equals(UserTypeEnum::TYPE_EMPLOYEE())) {
            $this->attr = [
                'url' => config('app.url') . '/app/manager/bids/' . $this->bid->id,
                'phone' => $this->bid->user->phone,
                'email' => $this->bid->user->email,
                'position' => 'Агент',
                'fio' => $this->bid->user->fio,
                'message' => $this->message,
            ];
        } elseif ($role->equals(UserTypeEnum::TYPE_AGENT())) {
            $manager = $this->bid->manager ?? $this->bid->user->agent->manager;
            $this->attr = [
                'url' => config('app.url') . '/app/bids/' . $this->bid->id,
                'phone' => $manager->phone,
                'email' => $manager->email,
                'position' => 'Менеджер',
                'fio' => $manager->fio,
                'message' => $this->message,
            ];
        }
    }

    /**
     * Определите, нужно ли отправлять уведомление: БД
     *
     * @param mixed $notifiable
     *
     * @return bool
     */
    private function shouldSendDatabase(mixed $notifiable): bool
    {
        return true;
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
        return $notifiable->notification_settings['new_message'] ?? false;
    }
}
