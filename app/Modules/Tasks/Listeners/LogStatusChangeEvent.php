<?php

namespace App\Modules\Tasks\Listeners;

use App\Events\Contracts\ModelEventInterface;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Models\TaskLog;

class LogStatusChangeEvent
{
    public function handle(ModelEventInterface $event): void
    {
        if (!($event instanceof TaskCreated || $event instanceof TaskStatusChanged)) {
            return;
        }

        $task = $event->getModel();

        $log = new TaskLog();

        $log->message = $event->message ?? null;
        $log->task_id = $task->id;
        $log->user_id = $event->getCausedById();
        $log->type = EventType::STATUS_CHANGE;

        $log->content = [
            'old' => ['status' => $task->wasRecentlyCreated ? null : $task->getOriginal('status')],
            'new' => ['status' => $task->status]
        ];

        $log->save();
    }
}
