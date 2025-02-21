<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

readonly class PlannedDateManager
{

    private const START_OF_DATE = 9;
    private const END_OF_DATE = 18;

    public function __construct(
        private TaskRepository $taskRepository)
    {
    }

    /**
     * Старт задачи после возвращения.
     *
     * @param Task $task
     *
     * @return void
     */
    public function startTask(Task $task): void
    {
        $previous = Carbon::now();
        $task->planned_finish_date =
            $this->checkDate($previous
                ->addMinutes($task->estimate_in_minutes)
                ->clone()
            );
        $task->save();
        $this->recalculateCurrent($task->responsible_id, $task->planned_finish_date->clone());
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
        $estimateInMinutes = max($task->estimate_in_minutes - $task->getTimeSpentInMinutes(), 0);
        $task->planned_finish_date =
            $this->checkDate($previous
                ->addMinutes($estimateInMinutes)
                ->clone()
            );
        $task->save();
        $this->recalculateCurrent($task->responsible_id, $task->planned_finish_date->clone());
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
        $this->recalculateCurrent($task->responsible_id, $task->finish_date->clone());
    }

    public function changeResponsibleUser(Task $task): void
    {
        /** @var Task|null $executingTask */
        $executingTask = $this->taskRepository->getExecutingTaskByResponsible($task->responsible_id);
        $previous = Carbon::now();
        if ($executingTask) {
            $previous = $executingTask->planned_finish_date->clone();
        }
        $this->recalculateCurrent($task->responsible_id, $previous);
    }

    public function changeEstimate(Task $task): void
    {
        if ($task->status === TaskStatus::NEW) {
            /** @var Task|null $executingTask */
            $previous = $this->taskRepository->getLastPlannedDateFinish($task->responsible_id);
            $previous = empty($previous) ? Carbon::now() : Carbon::parse($previous);

            $tasks = Task::where('status', TaskStatus::NEW)
                ->where('responsible_id', $task->responsible_id)
                ->whereNotNull('estimate_in_minutes')
                ->orderBy('responsible_date')
                ->get();
            foreach ($tasks as $i => $item) {
                $item->planned_start_date = $this->checkDate($previous->clone());
                $item->planned_finish_date =
                    $this->checkDate($previous->addMinutes($item->estimate_in_minutes)->clone());
                $item->save();
            }
            return;
        }
        /** @var Task|null $executingTask */
        $previous = $this->taskRepository->getLastPlannedDateFinish($task->responsible_id);
        $previous = empty($previous) ? Carbon::now() : Carbon::parse($previous);

        $tasks = Task::where('status', TaskStatus::RETURNED)
            ->where('responsible_id', $task->responsible_id)
            ->whereNotNull('estimate_in_minutes')
            ->orderBy('responsible_date')
            ->get();
        /**
         * @var int $i
         * @var Task $item
         */
        foreach ($tasks as $i => $item) {
            if ($item->id !== $task->id) {
                $item->planned_start_date = $this->checkDate($previous->clone());
            } else {
                $previous = Carbon::parse($item->planned_start_date);
            }
            $estimateInMinutes = max($item->estimate_in_minutes - $item->getTimeSpentInMinutes(), 0);
            $item->planned_finish_date =
                $this->checkDate($previous->addMinutes($estimateInMinutes)->clone());
            $item->save();
        }
    }

    /**
     * Пересчитать актуальные задачи.
     *
     * @param string $responsibleId
     * @param Carbon $previous
     *
     * @return void
     */
    private function recalculateCurrent(string $responsibleId, Carbon $previous): void
    {
        $previous = $this->setTaskByStatus($responsibleId, $previous, TaskStatus::PAUSED->value);
        $previous = $this->setTaskByStatus($responsibleId, $previous, TaskStatus::RETURNED->value);
        $this->setTaskByStatus($responsibleId, $previous, TaskStatus::NEW->value);
    }

    /**
     * @param string $responsibleId
     * @param Carbon $previous
     * @param string $status
     *
     * @return Carbon
     */
    private function setTaskByStatus(string $responsibleId, Carbon $previous, string $status): Carbon
    {
        $tasks = Task::where('status', $status)
            ->where('responsible_id', $responsibleId)
            ->whereNotNull('estimate_in_minutes')
            ->orderBy('responsible_date')
            ->get();
        foreach ($tasks as $i => $task) {
            $task->planned_start_date = $this->checkDate($previous->clone());
            $task->planned_finish_date =
                $this->checkDate($previous->addMinutes($task->estimate_in_minutes)->clone());
            $task->save();
        }
        return $previous;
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
        if ($date >= $maxDate) {
            return $date->addDay()->setHour(self::START_OF_DATE);
        }
        if ($date->hour < self::START_OF_DATE) {
            return $date->setHour(self::START_OF_DATE);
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
