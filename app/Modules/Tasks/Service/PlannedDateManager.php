<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Collection;

readonly class PlannedDateManager
{

    private const START_OF_DATE = 9;
    private const END_OF_DATE = 18;

    /**
     * Старт задачи.
     *
     * @param Task $task
     *
     * @return void
     */
    public function startTask(Task $task): void
    {
        $previous = Carbon::now();
        $previous = $this->checkDate($previous->addMinutes($task->getRestEstimateInMinutes()));
        $task->planned_finish_date = $previous->clone();
        $task->save();
        $this->recalculateAll($task->responsible_id, $previous);
    }

    /**
     * Старт задачи после возвращения.
     *
     * @param Task $task
     *
     * @return void
     */
    public function startTaskAfterReturned(Task $task): void
    {
        $previous = Carbon::now();
        $previous = $this->checkDate($previous->addMinutes($task->getRestEstimateInMinutes()));
        $task->planned_finish_date = $previous->clone();
        $task->save();
        $this->recalculateAll($task->responsible_id, $previous);
    }

    /**
     * Завершили задачу.
     * Исправляем время задач, которые в стеке
     *
     * @param Task $task
     *
     * @return void
     */
    public function finishTask(Task $task): void
    {
        $this->recalculateAll($task->responsible_id, $task->finish_date->clone());
    }

    public function changeResponsibleUser(Task $task, string $previousResponsibleId): void
    {
        if (!$task->planned_start_date || !$task->estimate_in_minutes) {
            return;
        }

        // Меняем стек задач для бывшего исполнителя
        $previous = Carbon::parse($task->planned_start_date);
        $this->recalculateAll($previousResponsibleId, $previous, $task->responsible_date);

        // Меняем задачи для нового исполнителя
        $previous = Carbon::now();
        /** @var Task $currentTask */
        $currentTask = Task::where('status', TaskStatus::EXECUTING)
            ->where('responsible_id', $task->responsible_id)
            ->first();
        if ($currentTask) {
            $previous = Carbon::parse($currentTask->planned_finish_date);
        }
        $this->recalculateAll($task->responsible_id, $previous);
    }

    public function changeEstimate(Task $task): void
    {
        $previous = Carbon::parse($task->planned_start_date)->clone();
        $previous = $this->checkDate($previous->addMinutes($task->getRestEstimateInMinutes()));
        $task->planned_finish_date = $previous->clone();
        $task->save();
        $this->recalculateAll($task->responsible_id, $previous, $task->responsible_date);
    }

    /**
     * Пересчитать актуальные задачи.
     *
     * @param string      $responsibleId
     * @param Carbon      $previous
     * @param Carbon|null $responsibleDate
     *
     * @return void
     */
    private function recalculateAll(string $responsibleId, Carbon $previous, Carbon|null $responsibleDate = null): void
    {
        $query = Task::query()->whereIn('status', [TaskStatus::NEW, TaskStatus::RETURNED, TaskStatus::PAUSED])
            ->where('responsible_id', $responsibleId)
            ->whereNotNull('estimate_in_minutes')
            ->whereNotNull('responsible_date');
        if (!empty($responsibleDate)) {
            $query->where('responsible_date', '>', $responsibleDate);
        }
        $query->orderBy('responsible_date');
        $this->recalculate(collect($query->get()), $previous);
    }


    /**
     * @param Collection $tasks
     * @param Carbon     $previous
     *
     * @return void
     */
    private function recalculate(Collection $tasks, Carbon $previous): void
    {
        /** @var Task $task */
        foreach ($tasks as $task) {
            $task->planned_start_date = $previous->clone();
            $previous = $this->checkDate($previous->addMinutes($task->getRestEstimateInMinutes()));
            $task->planned_finish_date = $previous->clone();
            $task->save();
        }
    }

    /**
     * @param Carbon $date
     *
     * @return Carbon
     */
    private function checkDate(Carbon $date): Carbon
    {
        $date = $this->checkWorkingHours($date);
        return $this->checkWorkingDay($date);
    }

    /**
     * @param Carbon $date
     *
     * @return Carbon
     */
    private function checkWorkingHours(Carbon $date): Carbon
    {
        $maxDate = $date->clone()->setHour(self::END_OF_DATE)->setMinute(0)->setSecond(0);
        if ($date > $maxDate) {
            $seconds = $date->diffInSeconds($maxDate);
            $date->addDay()
                ->setHour(self::START_OF_DATE)
                ->setMinute(0)
                ->setSecond(0)
                ->addSeconds($seconds);
            return $this->checkWorkingHours($date);
        }
        $minDate = $date->clone()->setHour(self::START_OF_DATE)->setMinute(0)->setSecond(0);
        if ($date < $minDate) {
            $date->setHour(self::START_OF_DATE)
                ->setMinute(0)
                ->setSecond(0);
            return $date;
        }
        return $date;
    }

    /**
     * @param Carbon $date
     *
     * @return Carbon
     */
    private function checkWorkingDay(Carbon $date): Carbon
    {
        while ($date->isWeekend()) {
            $date->addDay();
        }
        return $date;
    }
}
