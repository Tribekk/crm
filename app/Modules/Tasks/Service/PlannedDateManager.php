<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;

readonly class PlannedDateManager
{
    /**
     * @param Task $task
     *
     * @return void
     */
    public static function startLunch(Task $task): void
    {
        if (empty($task->planned_finish_date)) {
            return;
        }
        $task->planned_finish_date = $task->planned_finish_date->clone()
            ->addSeconds(Config::get('work-process.lunch-duration'));
        $task->save();
    }

    /**
     * @param Task $task
     *
     * @return void
     */
    public static function endLunch(Task $task): void
    {
        if (empty($task->planned_finish_date)) {
            return;
        }
        $lunch = $task->responsibleUser->getLunchToday();
        if (!$lunch) {
            return;
        }
        $duration = min(Config::get('work-process.lunch-duration'), $lunch->inSeconds());
        if ($duration === Config::get('work-process.lunch-duration')) {
            return;
        }
        $task->planned_finish_date = $task->planned_finish_date->clone()
            ->addSeconds(-1 * Config::get('work-process.lunch-duration'))
            ->addSeconds($duration);
        $task->save();
    }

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
        $currentTask = Task::whereIn('status', [TaskStatus::EXECUTING, TaskStatus::LUNCH])
            ->where('responsible_id', $responsibleId)
            ->first();
        $previous = ($currentTask->planned_finish_date ?? null)
            ? $currentTask->planned_finish_date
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
        $maxDate = $date->clone()->setHour(Config::get('work-process.end-working-day'))
            ->setMinute(0)
            ->setSecond(0);
        if ($date > $maxDate) {
            $seconds = $date->diffInSeconds($maxDate);
            $date->addDay()
                ->setHour(Config::get('work-process.start-working-day'))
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
