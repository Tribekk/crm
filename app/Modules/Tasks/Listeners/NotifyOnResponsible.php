<?php

namespace App\Modules\Tasks\Listeners;

use App\Models\User;
use App\Modules\Tasks\Events\TaskResponsibleChanged;
use App\Modules\Tasks\Notifications\TaskResponsibleChangedNotification;

class NotifyOnResponsible
{
    public function handle(TaskResponsibleChanged $event): void
    {
        /** @var User $targetUser */
        $targetUser = User::query()->find($event->dto->responsibleUser->id);
        $targetUser->notify(new TaskResponsibleChangedNotification($event->task));
    }
}
