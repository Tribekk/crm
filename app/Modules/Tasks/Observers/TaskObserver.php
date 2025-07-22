<?php

namespace App\Modules\Tasks\Observers;

use App\Modules\Tasks\Events\TaskChanged;
use App\Modules\Tasks\Events\TaskResponsibleChanged;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Models\Task;

class TaskObserver
{
    public function updated(Task $task): void
    {
        if ($task->hasEvent(TaskStatusChanged::class)) {
            event($task->pullEvent(TaskStatusChanged::class));
        }
        if ($task->hasEvent(TaskChanged::class)) {
            event($task->pullEvent(TaskChanged::class));
        }
        if ($task->hasEvent(TaskResponsibleChanged::class)) {
            event($task->pullEvent(TaskResponsibleChanged::class));
        }
    }
}
