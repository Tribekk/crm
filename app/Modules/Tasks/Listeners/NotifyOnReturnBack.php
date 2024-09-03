<?php

namespace App\Modules\Tasks\Listeners;

use App\Modules\Tasks\Events\TaskReturnedBack;
use App\Modules\Tasks\Notifications\TaskReturnedBackNotification;
use App\Modules\Tasks\Service\TasksService;

class NotifyOnReturnBack
{
    public function __construct(
        private readonly TasksService $tasksService,
    )
    {
    }

    public function handle(TaskReturnedBack $event): void
    {
        $task = $event->task;

        if ($task->responsible_id !== $task->author_id) {
            $event->task->responsibleUser->notify(new TaskReturnedBackNotification($event->task));

            $this->tasksService->markAsNonViewed($task, $event->task->responsibleUser);
        }
    }
}
