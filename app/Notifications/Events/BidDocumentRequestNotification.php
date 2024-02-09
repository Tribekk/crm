<?php

namespace App\Notifications\Events;

use App\Enums\UserTypeEnum;
use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\BidDocumentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Class BidDocumentRequestNotification
 *
 * @package App\Notifications\Events
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidDocumentRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var Bid
     */
    protected Bid $bid;

    /** @var string Наименование запрашиваемого документа */
    protected string $title;

    protected array $attr = [];

    /**
     * ChangeStatusNotification constructor.
     *
     * @param Bid    $bid
     * @param string $message
     */
    public function __construct(Bid $bid, string $title)
    {
        $this->bid = $bid;
        $this->title = $title;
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
        return ['mail'];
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
        $this->prepareData($notifiable);
        return new BidDocumentRequest($this->bid, $this->attr);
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
        $manager = $this->bid->manager ?? $this->bid->user->agent->manager;
        $this->attr = [
            'url' => config('app.url') . '/app/bids/' . $this->bid->id,
            'phone' => $manager->phone,
            'email' => $manager->email,
            'position' => 'Менеджер',
            'fio' => $manager->fio,
            'title' => $this->title,
        ];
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
        return $notifiable->notification_settings['document_request'] ?? false;
    }
}
