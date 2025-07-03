<?php

namespace App\Modules\Tasks\Listeners;

use App\Events\Contracts\ModelEventInterface;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Models\TaskLog;

class LogTaskCreated
{
    public function handle(ModelEventInterface $event): void
    {
        if (!($event instanceof TaskCreated)) {
            return;
        }

        $task = $event->getModel();

        $log = new TaskLog();

        $log->message = $event->message ?? null;
        $log->task_id = $task->id;
        $log->user_id = $event->getCausedById();
        $log->type = EventType::CREATED;

        $log->content = [
            'old' => ['status' => null, 'type_id' => null, 'message' => null, 'responsible_id' => null, 'planned_date' => null],
            'new' => ['status' => $task->status, 'type_id' => $task->type_id, 'message' => $task->message, 'responsible_id' => $task->responsible_id, 'planned_date' => $task->planned_date]
        ];

        $log->save();
    }
}
