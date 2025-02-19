<?php

namespace App\Modules\Tasks\Service;

use App\Models\User;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use Carbon\Carbon;

readonly class TasksPlannedDateService
{
    /**
     * Пересчитать плановые даты взятия задачи в работу и исполнения задачи для исполнителя
     *
     * @param User $repository
     *
     * @return void
     */
    public static function recalculate(User $repository): void
    {
//        $tasks = Task::where('responsible_id', $repository->id)
//            ->whereNot('status', TaskStatus::FINISHED->value)
//            ->orderBy('responsible_date')
//            ->get();
//        $finishCurrentTask = self::getFinishTimeCurrent($repository);
//        dd($tasks);
    }

    private static function getFinishTimeCurrent(User $repository): Carbon
    {
//        $tasks = Task::where('responsible_id', $repository->id)
//            ->whereNot('status', TaskStatus::FINISHED->value)
//            ->whereNot('status', TaskStatus::NEW->value)
//            ->orderBy('responsible_date')
//            ->get();
//        $tasks = collect($tasks)->map(function (Task $task) {
//            return $task->start_date->addMinutes($task->estimate_in_minutes);
//        });
//        return $tasks->max();
    }
}
