<?php

namespace App\Modules\Tasks\Notifications;

use App\Modules\Tasks\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TaskCommentNotification extends Notification implements ShouldQueue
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
            'title' => 'Новый комментарий к задаче',
            'message' => 'Появился новый комментарий к задаче ' . $this->task->id,
            'action' => '/tasks/' . $this->task->id,
            'object' => 'task',
            'type' => 'message',
        ];
    }
}
