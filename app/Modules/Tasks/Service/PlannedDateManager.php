<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use Carbon\Carbon;

readonly class PlannedDateManager
{
    /**
     * Пересчитать актуальные задачи для исполнителя
     *
     * @param string $responsibleId
     *
     * @return void
     */
    public static function recalculate(string $responsibleId): void
    {
        /** @var Task $currentTask */
        $currentTask = Task::where('status', TaskStatus::EXECUTING)
            ->where('responsible_id', $responsibleId)
            ->first();
        $previous = ($currentTask->planned_finish_date ?? null)
            ? Carbon::parse($currentTask->planned_finish_date)
            : Carbon::now();

        $query = Task::query()->whereIn('status', [TaskStatus::READY, TaskStatus::VERIFIED, TaskStatus::PAUSED])
            ->where('responsible_id', $responsibleId)
            ->whereNotNull('estimate_in_minutes')
            ->whereNotNull('responsible_date');
        $taskStack = $query->orderBy('responsible_date')->get();
        $taskStack = collect($taskStack)->sort(function ($a, $b) {
            if ($a->is_urgency === $b->is_urgency) {
                return 0;
            }
            return $a->is_urgency > $b->is_urgency ? -1 : 1;
        });

        /** @var Task $task */
        foreach ($taskStack as $task) {
            $task->planned_start_date = $previous->clone();
            $previous = self::checkDate($previous->addMinutes($task->getRestEstimateInMinutes()));
            $task->planned_finish_date = $previous->clone();
            $task->save();
        }
    }

    /**
     * @param Carbon $date
     *
     * @return Carbon
     */
    private static function checkDate(Carbon $date): Carbon
    {
        $date = self::checkWorkingHours($date);
        return self::checkWorkingDay($date);
    }

    /**
     * @param Carbon $date
     *
     * @return Carbon
     */
    private static function checkWorkingHours(Carbon $date): Carbon
    {
        $maxDate = $date->clone()->setHour(ProductionCalendarService::getEndOfWorkingDayHour())->setMinute(0)->setSecond(0);
        if ($date > $maxDate) {
            $seconds = $date->diffInSeconds($maxDate);
            $date->addDay()
                ->setHour(ProductionCalendarService::getStartOfWorkingDayHour())
                ->setMinute(0)
                ->setSecond(0)
                ->addSeconds($seconds);
            return self::checkWorkingHours($date);
        }
        $minDate = ProductionCalendarService::getStartOfWorkingDay($date);
        if ($date < $minDate) {
            return $minDate->clone();
        }
        return $date;
    }

    /**
     * @param Carbon $date
     *
     * @return Carbon
     */
    private static function checkWorkingDay(Carbon $date): Carbon
    {
        while ($date->isWeekend()) {
            $date->addDay();
        }
        return $date;
    }
}
