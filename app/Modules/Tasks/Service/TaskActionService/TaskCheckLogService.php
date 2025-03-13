<?php

namespace App\Modules\Tasks\Service\TaskActionService;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskCheckLog;

readonly class TaskCheckLogService extends AbstractTaskActionLogService
{
    public function getActiveRecord(Task $task, string $userId): ?TaskCheckLog
    {
        /** @var TaskCheckLog $logRecord */
        $logRecord = $task->checkLogs()
            ->whereNull('finished_at')
            ->first();
        return $logRecord;
    }
}
