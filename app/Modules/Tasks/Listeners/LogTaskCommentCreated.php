<?php

namespace App\Modules\Tasks\Listeners;

use App\Events\Contracts\ModelEventInterface;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Events\TaskCommentCreated;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Models\TaskLog;

class LogTaskCommentCreated
{
    public function handle(ModelEventInterface $event): void
    {
        if (!($event instanceof TaskCommentCreated)) {
            return;
        }

        $task = $event->getModel();

        $log = new TaskLog();

        $log->message = $event->message ?? null;
        $log->task_id = $task->id;
        $log->user_id = $event->getCausedById();
        $log->type = EventType::COMMENT_CREATED;

        $log->content = [
            'old' => ['message' => null],
            'new' => ['message' => $event->message, 'type_id' => $task->type_id]
        ];

        $log->save();
    }
}
