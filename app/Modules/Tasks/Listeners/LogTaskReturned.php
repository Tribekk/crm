<?php

namespace App\Modules\Tasks\Listeners;

use App\Models\User;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Events\TaskReturned;
use App\Modules\Tasks\Models\TaskLog;

class LogTaskReturned
{
    public function handle(TaskReturned $event): void
    {
        $task = $event->task;
        $log = new TaskLog();

        $log->message = $event->dto->message;
        $log->task_id = $task->id;
        $log->user_id = $event->getCausedById();
        $log->type = EventType::RESPONSIBLE_CHANGE;

        $oldRecord = [];
        $newRecord = [];

        # TODO: временное решение. позже убрать сохранение фио
        /** @var User $oldUser */
        $oldUser = User::query()->find($task->getOriginal('responsible_id'));

        $oldRecord['responsible_id'] = $oldUser->id;
        $oldRecord['responsible_fio'] = $oldUser->fio;

        $newRecord['responsible_id'] = $task->responsible_id;
        $newRecord['responsible_fio'] = $task->responsibleUser->fio;

        if (empty($oldRecord) || empty($newRecord)) {
            return;
        }

        $log->content = ['old' => $oldRecord, 'new' => $newRecord];

        $log->save();
    }
}
