<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskStatusLog;
use App\Modules\Tasks\Models\TaskTime;

class TaskStatusLogService
{
    private const MANDATORY_COMPLETION = [
        TaskStatus::EXECUTING,
        TaskStatus::LUNCH,
        TaskStatus::PAUSED,
        TaskStatus::CHECK,
    ];

    /**
     * @param Task            $task
     * @param string|null     $userId
     * @param TaskStatus      $status
     * @param TaskStatus|null $oldStatus
     *
     * @return TaskStatusLog|null
     */
    public static function log(
        Task        $task,
        ?string     $userId,
        TaskStatus  $status,
        ?TaskStatus $oldStatus = null
    ): TaskStatusLog|null
    {
        if ($oldStatus) {
            $log = self::getActiveRecord($task, $oldStatus);
            if ($log) {
                $log->finished_at = now();
                $log->save();
            }
            if (!$log && in_array($oldStatus, self::MANDATORY_COMPLETION)) {
                return null;
            }
        }
        $log = new TaskStatusLog();
        $log->started_at = now();
        $log->task_id = $task->id;
        $log->user_id = $userId;
        $log->status = $status;
        $log->save();
        return $log;
    }

    /**
     * @param Task $task
     *
     * @return void
     */
    public static function clear(Task $task): void
    {
        TaskStatusLog::where('task_id', $task->id)->delete();
        TaskTime::where('task_id', $task->id)->delete();
    }

    private static function getActiveRecord(Task $task, TaskStatus $status): ?TaskStatusLog
    {
        return TaskStatusLog::where('task_id', $task->id)
            ->where('status', $status->value)
            ->whereNull('finished_at')
            ->first();
    }
}
