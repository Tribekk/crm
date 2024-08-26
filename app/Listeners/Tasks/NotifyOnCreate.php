<?php

namespace App\Listeners\Tasks;

use App\Events\Tasks\TaskCreated;
use App\Notifications\Events\NewTaskNotification;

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
