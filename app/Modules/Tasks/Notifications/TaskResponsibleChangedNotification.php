<?php

namespace App\Modules\Tasks\Notifications;

use App\Modules\Tasks\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TaskResponsibleChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly Task $task,
    )
    {
    }

    public function via(): array
    {
        return ['database'];
    }

    public function toArray(): array
    {
        return [
            'title' => 'Задача',
            'message' => "Вы были назначены ответственным по задаче \"{$this->task->message}\"",
            'action' => '/tasks/' . $this->task->id,
            'object' => 'task',
            'type' => 'message',
        ];
    }
}
