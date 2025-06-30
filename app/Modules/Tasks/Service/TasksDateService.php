<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Enums\TaskStatus;

readonly class TasksDateService
{
    /**
     * @param        $task
     *
     * @return void
     */
    public static function ready($task): void
    {
        $task->start_date = null;
        $task->finish_date = null;
        $task->save();
    }

    /**
     * @param        $task
     *
     * @return void
     */
    public static function start($task): void
    {
        $firstExecuting = TaskStatusLogService::getRecordByUser($task, TaskStatus::EXECUTING);
        $task->start_date = $firstExecuting->started_at ?? now();
        $task->finish_date = null;
        $task->save();
    }

    /**
     * @param        $task
     *
     * @return void
     */
    public static function finish($task): void
    {
        $task->finish_date = now();
        $task->save();
    }
}
