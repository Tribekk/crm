<?php

namespace App\Modules\Tasks\Listeners;

use App\Events\Contracts\ModelEventInterface;
use App\Models\TaskLog;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Events\TaskUpdated;

class LogEvent
{
    public function handle(ModelEventInterface $event): void
    {
        if (!($event instanceof TaskCreated || $event instanceof TaskUpdated)) {
            return;
        }

        $task = $event->getModel();

        $log = new TaskLog();

        $log->message = $event->message ?? null;
        $log->status = $task->status;
        $log->previous_status = $task->wasRecentlyCreated ? null : $task->getOriginal('status');
        $log->task_id = $task->id;
        $log->user_id = $event->getCausedById();

        $log->save();
    }
}
