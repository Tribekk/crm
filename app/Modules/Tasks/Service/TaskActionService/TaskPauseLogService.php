<?php

namespace App\Modules\Tasks\Service\TaskActionService;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskPauseLog;

readonly class TaskPauseLogService extends AbstractTaskActionLogService
{
    public function getActiveRecord(Task $task, string $userId): ?TaskPauseLog
    {
        /** @var TaskPauseLog $logRecord */
        $logRecord = $task->pauseLogs()
            // ->where('user_id', $userId)
            ->whereNull('finished_at')
            ->first();
        return $logRecord;
    }
}
