<?php

namespace App\Listeners\Tasks;

use App\Events\Tasks\TaskCommentAdded;
use App\Notifications\Events\TaskCommentNotification;

class NotifyRelatedUsersOnComment
{
    public function handle(TaskCommentAdded $event): void
    {
        $task = $event->task;

        if (!in_array($event->userId, [$task->responsible_id, $task->author_id])) {
            if ($task->responsible_id !== $task->author_id) {
                $event->task->author->notify(new TaskCommentNotification($task));
            }
            $event->task->responsibleUser->notify(new TaskCommentNotification($task));
        } else if ($event->userId === $task->responsible_id && $event->userId !== $task->author_id) {
            $event->task->author->notify(new TaskCommentNotification($task));
        } else if ($event->userId === $task->author_id && $event->userId !== $task->responsible_id) {
            $event->task->responsibleUser->notify(new TaskCommentNotification($task));
        }
    }
}
