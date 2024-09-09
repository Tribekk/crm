<?php

namespace App\Modules\Tasks\Listeners;

use App\Models\User;
use App\Modules\Tasks\Events\TaskReturned;
use App\Modules\Tasks\Notifications\TaskReturnedNotification;

class NotifyOnReturn
{
    public function handle(TaskReturned $event): void
    {
        /** @var User $targetUser */
        $targetUser = User::query()->find($event->dto->targetUserId);
        $targetUser->notify(new TaskReturnedNotification($event->task));
    }
}
