<?php

namespace App\Modules\Tasks\Listeners;

use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Notifications\Task\NewTaskNotification;

class NotifyOnCreate
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;

        if ($task->responsible_id !== $task->author_id) {
            $event->task->responsibleUser->notify(new NewTaskNotification($event->task));
        }
    }
}
