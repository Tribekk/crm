<?php

namespace App\Console\Commands;

use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TaskPlannedDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'task-planned-date';

    private const START_OF_DATE = 9;
    private const END_OF_DATE = 18;

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->responsibleDateTasks();
        $this->executingTasks();
        $this->setTaskByStatus(TaskStatus::FINISHED->value);
        $this->setTaskByStatus(TaskStatus::EXECUTING->value);
        $this->setTaskByStatus(TaskStatus::PAUSED->value);
        $this->setTaskByStatus(TaskStatus::RETURNED->value);
        $this->setTaskByStatus(TaskStatus::NEW->value);
    }

    private function responsibleDateTasks(): void
    {
        DB::update("
            UPDATE tasks
            SET start_date = responsible_date
            WHERE start_date IS NULL AND responsible_date IS NOT NULL
        ");
        DB::update("
            UPDATE tasks
            SET responsible_date = start_date
            WHERE responsible_date IS NULL AND start_date IS NOT NULL
        ");
        DB::update("
            UPDATE tasks
            SET status = 'NEW'
            WHERE responsible_date IS NULL AND start_date IS NULL
        ");
    }

    /**
     * @return void
     */
    private function executingTasks(): void
    {
        $tasks = Task::where('status', TaskStatus::EXECUTING->value)
            ->orderBy('responsible_date')
            ->get();
        $responsibleGroupBy = collect($tasks)->groupBy('responsible_id');
        foreach ($responsibleGroupBy as $responsibleTasks) {
            foreach ($responsibleTasks as $i => $task) {
                if ($i === 0) {
                    continue;
                }
                $task->status = TaskStatus::PAUSED;
                $task->save();
            }
        }
    }

    /**
     * @param string $status
     *
     * @return void
     */
    private function setTaskByStatus(string $status): void
    {
        $tasks = Task::where('status', $status)
            ->orderBy('responsible_date')
            ->get();
        $responsibleGroupBy = collect($tasks)->groupBy('responsible_id');
        foreach ($responsibleGroupBy as $id => $responsibleTasks) {
            $previous = $this->getLastTaskByStatus($id, $status);
            foreach ($responsibleTasks as $i => $task) {
                if (is_null($previous) || $previous < $task->responsible_date) {
                    $previous = Carbon::parse($task->responsible_date);
                }
                if (!$task->planned_start_date) {
                    $task->planned_start_date = $this->checkDate($previous->clone());
                } else {
                    $previous = $task->planned_start_date->clone();
                }
                if (!$task->planned_finish_date) {
                    $task->planned_finish_date =
                        $this->checkDate($previous->addMinutes($task->estimate_in_minutes)->clone());
                } else {
                    $previous = $task->planned_finish_date->clone();
                }
                $task->save();
            }
        }
    }

    /**
     * @param string $responsible
     * @param string $status
     *
     * @return mixed|null
     */
    private function getLastTaskByStatus(string $responsible, string $status): mixed
    {
        if ($status === TaskStatus::FINISHED->value) {
            return null;
        }
        $query = Task::query();
        if ($status === TaskStatus::EXECUTING->value) {
            $query->where('status', TaskStatus::FINISHED->value);
        } elseif ($status === TaskStatus::PAUSED->value) {
            $query->whereIn('status', [
                TaskStatus::FINISHED->value,
                TaskStatus::EXECUTING->value,
            ]);
        } elseif ($status === TaskStatus::RETURNED->value) {
            $query->whereIn('status', [
                TaskStatus::FINISHED->value,
                TaskStatus::EXECUTING->value,
                TaskStatus::PAUSED->value,
            ]);
        } else {
            $query->whereIn('status', [
                TaskStatus::FINISHED->value,
                TaskStatus::EXECUTING->value,
                TaskStatus::PAUSED->value,
                TaskStatus::RETURNED->value,
            ]);
        }

        $date = collect($query->where('responsible_id', $responsible)
            ->orderBy('responsible_date')
            ->get())->max('planned_finish_date');
        return $date ? Carbon::parse($date) : null;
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
