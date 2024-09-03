<?php

namespace App\Modules\Tasks\Listeners;

use App\Modules\Tasks\Events\TaskReturned;
use App\Modules\Tasks\Notifications\TaskReturnedNotification;
use App\Modules\Tasks\Service\TasksService;

class NotifyOnReturn
{
    public function __construct(
        private readonly TasksService $tasksService,
    )
    {
    }

    public function handle(TaskReturned $event): void
    {
        $task = $event->task;

        if ($task->responsible_id !== $task->author_id) {
            $event->task->author->notify(new TaskReturnedNotification($event->task));

            $this->tasksService->markAsNonViewed($task, $event->task->author);
        }
    }
}
