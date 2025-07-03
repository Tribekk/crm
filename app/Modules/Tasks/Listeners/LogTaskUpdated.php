<?php

namespace App\Modules\Tasks\Listeners;

use App\Models\User;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Events\TaskResponsibleChanged;
use App\Modules\Tasks\Models\TaskLog;
use App\Modules\Tasks\Service\EstimateParser;

class LogTaskUpdated
{
    public function handle(TaskResponsibleChanged $event): void
    {
        $parser = new EstimateParser();
        $task = $event->getModel();

        $log = new TaskLog();

        $log->message = $event->message ?? null;
        $log->task_id = $task->id;
        $log->user_id = $event->getCausedById();

        if ($task->isDirty('responsible_id')) {
            $log->type = EventType::RESPONSIBLE_CHANGE;
        } else if ($task->isDirty('estimate_in_minutes')) {
            $log->type = EventType::ESTIMATE_CHANGE;
        }

        $oldRecord = ['type_id' => $task->type_id];
        $newRecord = ['type_id' => $task->type_id];

        if ($task->isDirty('estimate_in_minutes')) {
            $oldRecord['estimate_in_minutes'] = $task->getOriginal('estimate_in_minutes');
            $oldRecord['estimate_string'] = $parser->toString(($task->getOriginal('estimate_in_minutes') ?? 0) * 60);
            $newRecord['estimate_in_minutes'] = $task->estimate_in_minutes;
            $newRecord['estimate_string'] = $parser->toString(($task->estimate_in_minutes ?? 0) * 60);
        }

        if ($task->isDirty('responsible_id')) {
            # TODO: временное решение. позже убрать сохранение фио
            /** @var User $oldUser */
            $oldUser = User::query()->find($task->getOriginal('responsible_id'));

            $oldRecord['responsible_id'] = $oldUser->id;
            $oldRecord['responsible_fio'] = $oldUser->fio;

            $newRecord['responsible_id'] = $task->responsible_id;
            $newRecord['responsible_fio'] = $task->responsibleUser->fio;
        }

        if (empty($oldRecord) || empty($newRecord)) {
            return;
        }

        $log->content = ['old' => $oldRecord, 'new' => $newRecord];

        $log->save();
    }
}
