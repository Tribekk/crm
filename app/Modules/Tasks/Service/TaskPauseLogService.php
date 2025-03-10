<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskPauseLog;

class TaskPauseLogService
{
    public function start(Task $task, string $userId): TaskPauseLog
    {
        $log = new TaskPauseLog();

        $log->started_at = now();
        $log->task_id = $task->id;
        $log->user_id = $userId;
        $log->save();

        return $log;
    }

    public function finish(Task $task, string $userId): bool
    {
        $logRecord = $this->getActiveRecord($task, $userId);
        if (!$logRecord) {
            return false;
        }
        $logRecord->finished_at = now();
        $logRecord->save();
        return true;
    }

    public function getActiveRecord(Task $task, string $userId): ?TaskPauseLog
    {
        /** @var TaskPauseLog $logRecord */
        $logRecord = $task->pauseLog()
            ->where('user_id', $userId)
            ->whereNull('finished_at')
            ->first();

        return $logRecord;
    }
}
