<?php

namespace App\Notifications\Events;

use App\Enums\RoleEnum;
use App\Enums\UserTypeEnum;
use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Factories\Immediate\MailMessageFactory;
use Illuminate\Bus\Queueable;
use App\Enums\BidStatusTitleEnum;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Class ChangeStatusNotification
 *
 * @package App\Notifications
 */
class ChangeBidStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var Bid
     */
    protected Bid $bid;

    protected array $attr = [];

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
     * @return Bid
     */
    public function getBid(): Bid
    {
        return $this->bid;
    }

    /**
     * @param mixed $notifiable
     *
     * @return array|string
     */
    public function via(mixed $notifiable): array|string
    {
        return ['database', 'mail'];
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
        $this->prepareData($notifiable);
        return $this->getMailMessage() ?? new MailMessage();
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
        $bidStatus = BidStatusTitleEnum::STATUS_MAP[$this->bid->status];
        return [
            'title' => 'Заявка ' . $this->bid->number_request,
            'message' => 'Заявка ' . $this->bid->number_request . ' переведена в статус ' . $bidStatus,
            'action' => $this->getURL($notifiable),
            'object' => 'bid',
            'type' => 'status',
            'meta' => [
                'bidId' => $this->bid->id
            ],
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
     * @return MailMessage|null
     */
    protected function getMailMessage(): ?MailMessage
    {
        return (new MailMessageFactory($this->bid, $this->attr))->get();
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
            ];
        } elseif ($role->equals(UserTypeEnum::TYPE_AGENT())) {
            $manager = $this->bid->manager ?? $this->bid->user->agent->manager;
            $this->attr = [
                'url' => config('app.url') . '/app/bids/' . $this->bid->id,
                'phone' => ($manager->phone ?? ''),
                'email' => ($manager->email ?? ''),
                'position' => 'Менеджер',
                'fio' => ($manager->fio ?? ''),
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
        $statuses = $notifiable->notification_settings['statuses'] ?? [];
        return in_array($this->bid->status, $statuses);
    }
}
