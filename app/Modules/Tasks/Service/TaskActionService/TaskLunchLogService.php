<?php

namespace App\Modules\Tasks\Service\TaskActionService;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLunchLog;

readonly class TaskLunchLogService extends AbstractTaskActionLogService
{
    public function getActiveRecord(Task $task, string $userId): ?TaskLunchLog
    {
        /** @var TaskLunchLog $logRecord */
        $logRecord = $task->lunchLogs()
            // ->where('user_id', $userId)
            ->whereNull('finished_at')
            ->first();
        return $logRecord;
    }
}
