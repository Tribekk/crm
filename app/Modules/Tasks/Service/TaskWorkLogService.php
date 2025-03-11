<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskWorkLog;

class TaskWorkLogService
{
    public function start(Task $task, string $userId): TaskWorkLog
    {
        $log = new TaskWorkLog();

        $log->started_at = now();
        $log->task_id = $task->id;
        $log->user_id = $userId;
        $log->save();

        return $log;
    }

    public function finish(Task $task, string $userId): bool
    {
        $logRecord = $this->getActiveWorkLogRecord($task, $userId);
        if (!$logRecord) {
            return false;
        }
        $logRecord->finished_at = now();
        $logRecord->save();
        return true;
    }

    public function getActiveWorkLogRecord(Task $task, string $userId): ?TaskWorkLog
    {
        /** @var TaskWorkLog $logRecord */
        $logRecord = $task->workLogs()
            ->where('user_id', $userId)
            ->whereNull('finished_at')
            ->first();

        return $logRecord;
    }
}
