<?php

namespace App\Modules\Tasks\Listeners;

use App\Models\User;
use App\Modules\Tasks\Events\TaskChanged;
use App\Modules\Tasks\Notifications\TaskResponsibleChangedNotification;

class NotifyOnResponsible
{
    public function handle(TaskChanged $event): void
    {
        /** @var User $targetUser */
        $targetUser = User::query()->find($event->getCausedById());
        $targetUser->notify(new TaskResponsibleChangedNotification($event->task));
    }
}
