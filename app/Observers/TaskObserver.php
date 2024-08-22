<?php

namespace App\Observers;

use App\Events\Tasks\TaskUpdated;
use App\Models\Task;

class TaskObserver
{
    public function updated(Task $task): void
    {
        if ($task->hasEvent(TaskUpdated::class)) {
            event($task->pullEvent(TaskUpdated::class));
        }
    }
}
