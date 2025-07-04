<?php

namespace App\Modules\Tasks\Listeners;

use App\Modules\Tasks\Events\TaskChanged;
use App\Modules\Tasks\Models\TaskLog;

class LogTaskUpdated
{
    public function handle(TaskChanged $event): void
    {
        $task = $event->getModel();

        $log = new TaskLog();

        $log->message = $event->message ?? null;
        $log->task_id = $task->id;
        $log->user_id = $event->getCausedById();
        $log->type = $event->getEventType();

        $field = $event->getChangedField();

        $old = ['type_id' => $task->type_id];
        $old[$field] = $task->getOriginal($field);

        $new = ['type_id' => $task->type_id];
        $new[$field] = $task->{$field};

        $log->content = ['old' => $old, 'new' => $new];
        $log->save();
    }
}
