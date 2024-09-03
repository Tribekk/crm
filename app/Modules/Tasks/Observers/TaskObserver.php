<?php

namespace App\Modules\Tasks\Observers;

use App\Models\Task;
use App\Modules\Tasks\Events\TaskUpdated;

class TaskObserver
{
    public function updated(Task $task): void
    {
        if ($task->hasEvent(TaskUpdated::class)) {
            event($task->pullEvent(TaskUpdated::class));
        }
    }
}
