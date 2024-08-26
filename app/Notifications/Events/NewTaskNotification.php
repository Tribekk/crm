<?php

namespace App\Notifications\Events;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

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
        return ['database'];
    }

    public function toArray(): array
    {
        return [
            'title' => 'Новая задача',
            'message' => 'Вы были назначены ответственным по задаче ' . $this->task->id,
            'action' => '/tasks?taskId=' . $this->task->id,
            'object' => 'task',
            'type' => 'message',
        ];
    }
}
