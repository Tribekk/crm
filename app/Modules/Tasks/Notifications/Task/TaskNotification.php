<?php

namespace App\Modules\Tasks\Notifications\Task;

use App\Models\User;
use App\Modules\Tasks\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

abstract class TaskNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Task $task,
    )
    {
    }

    public function via(User $notifiable): array
    {
        return ($notifiable->notifications[$this->notification()] ?? null)
            ? ['database', 'mail']
            : ['database'];
    }

    protected function notification(): string
    {
        $class = explode('\\', static::class);
        return $class[count($class) - 1];
    }
}
