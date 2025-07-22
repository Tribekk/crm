<?php

namespace App\Modules\Tasks\Notifications\Task;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;

class NewTaskNotification extends TaskNotification implements ShouldQueue
{
    use Queueable;

    public function toArray(): array
    {
        return [
            'title' => 'Новая задача',
            'message' => new HtmlString("Вы были назначены ответственным по задаче: <br/><br/><b>{$this->task->message}</b>"),
            'action' => config('app.url') . "/app/tasks/{$this->task->id}",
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
                'actionUrl' => config('app.url') . "/app/tasks/{$this->task->id}",
                'actionText' => 'Перейти в задачу',
                'text' => new HtmlString("Вы были назначены ответственным по задаче: <br/><br/><b>{$this->task->message}</b>")
            ]);
    }
}
