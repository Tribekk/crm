<?php

namespace App\Modules\Tasks\Listeners;

use App\Models\User;
use App\Modules\Tasks\Events\TaskCommentCreated;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Notifications\TaskCommentNotification;
use App\Modules\Tasks\Service\TasksService;

class NotifyOnComment
{
    public function __construct(
        private readonly TasksService $tasksService,
    )
    {
    }

    public function handle(TaskCommentCreated $event): void
    {
        $task = $event->task;

        if (!in_array($event->userId, [$task->responsible_id, $task->author_id])) {
            if ($task->responsible_id !== $task->author_id) {
                $this->notify($task->author, $task);
            }
            $this->notify($task->responsibleUser, $task);
        } else if ($event->userId === $task->responsible_id && $event->userId !== $task->author_id) {
            $this->notify($task->author, $task);
        } else if ($event->userId === $task->author_id && $event->userId !== $task->responsible_id) {
            $this->notify($task->responsibleUser, $task);
        }
    }

    private function notify(User $user, Task $task): void
    {
        $user->notify(new TaskCommentNotification($task));
        $this->tasksService->markAsNonViewed($task, $user);
    }
}
