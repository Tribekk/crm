<?php

namespace App\Modules\Tasks\Notifications;

use App\Modules\Tasks\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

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
            'message' => "Вы были назначены ответственным по задаче \"{$this->task->message}\"",
            'action' => '/tasks/' . $this->task->id,
            'object' => 'task',
            'type' => 'message',
        ];
    }
}
