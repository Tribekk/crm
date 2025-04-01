<?php

namespace App\Modules\Tasks\Service\TaskActionService;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskActionLog;

abstract readonly class AbstractTaskActionLogService
{
    public function __construct(private TaskActionLog $model)
    {
    }

    /**
     * @param Task $task
     *
     * @return void
     */
    public static function clean(Task $task): void
    {
        TaskActionLog::where('task_id', $task->id)->delete();
    }

    public function start(Task $task, string $userId): TaskActionLog
    {
        $log = new $this->model();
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

    abstract public function getActiveRecord(Task $task, string $userId): ?TaskActionLog;
}
