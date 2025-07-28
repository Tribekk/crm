<?php

namespace App\Modules\Tasks\Notifications;

use App\Modules\Tasks\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class NewTaskNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly Task $task,
    )
    {
    }

    public function via(): array
    {
        return ['database', 'mail'];
    }

    public function toArray(): array
    {
        return [
            'title' => 'Новая задача',
            'message' => "Вы были назначены ответственным по задаче: <br/><b>{$this->task->message}</b>",
            'action' => '/tasks/' . $this->task->id,
            'object' => 'task',
            'type' => 'message',
        ];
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
        return (new MailMessage())
            ->subject('Новая задача')
            ->view('emails.notification', [
                'subject' => 'Новая задача',
                'actionUrl' => config('app.url') . "app/tasks/{$this->task->id}",
                'actionText' => 'Перейти в задачу',
                'text' => new HtmlString("Вы были назначены ответственным по задаче: <br/><br/><b>{$this->task->message}</b>")
            ]);
    }
}
