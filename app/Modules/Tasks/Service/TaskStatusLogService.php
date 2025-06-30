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
    public static function toggle(
        Task        $task,
        ?string     $userId,
        TaskStatus  $status,
        ?TaskStatus $oldStatus = null
    ): TaskStatusLog|null
    {
        if ($oldStatus && !self::finish($task, $oldStatus)) {
            return null;
        }
        return self::start($task, $userId, $status);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     * @param TaskStatus  $status
     *
     * @return TaskStatusLog
     */
    public static function start(
        Task       $task,
        ?string    $userId,
        TaskStatus $status
    ): TaskStatusLog
    {
        $log = new TaskStatusLog();
        $log->started_at = now();
        $log->task_id = $task->id;
        $log->user_id = $userId;
        $log->status = $status;
        $log->save();
        return $log;
    }

    /**
     * @param Task       $task
     * @param TaskStatus $status
     *
     * @return bool
     */
    public static function finish(
        Task       $task,
        TaskStatus $status
    ): bool
    {
        $log = self::getActiveRecord($task, $status);
        if ($log) {
            $log->finished_at = now();
            $log->save();
        }
        if (!$log && in_array($status, self::MANDATORY_COMPLETION)) {
            return false;
        }
        return true;
    }

    public static function getRecordByUser(Task $task, TaskStatus $status): ?TaskStatusLog
    {
        return TaskStatusLog::where('task_id', $task->id)
            ->where('status', $status->value)
            ->where('user_id', $task->responsible_id)
            ->orderBy('started_at')
            ->first();
    }

    private static function getActiveRecord(Task $task, TaskStatus $status): ?TaskStatusLog
    {
        return TaskStatusLog::where('task_id', $task->id)
            ->where('status', $status->value)
            ->whereNull('finished_at')
            ->first();
    }
}
