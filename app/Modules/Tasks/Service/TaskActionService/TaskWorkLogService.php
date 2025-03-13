<?php

namespace App\Modules\Tasks\Service\TaskActionService;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskWorkLog;

readonly class TaskWorkLogService extends AbstractTaskActionLogService
{
    public function getActiveRecord(Task $task, string $userId): ?TaskWorkLog
    {
        /** @var TaskWorkLog $logRecord */
        $logRecord = $task->workLogs()
            // ->where('user_id', $userId)
            ->whereNull('finished_at')
            ->first();
        return $logRecord;
    }
}
