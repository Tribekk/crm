<?php

namespace App\Modules\Tasks\Service\TimeSpent;

use App\Modules\Personnel\Enums\ProductionCalendarType;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Tasks\Enums\TimeSpentType;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskStatusLog;
use App\Modules\Tasks\Models\TaskTime;
use Carbon\Carbon;
use Illuminate\Support\Collection;

readonly class TaskTimeSpentService
{
    public function __construct(private Task $task)
    {
    }

    /**
     * @return $this
     */
    public function calculate(): static
    {
        $intervals = $this->breakInto(collect($this->task->executingLogs));
        $taskTime = $this->get();
        $taskTime->working = $intervals->filter(fn(IntervalDto $dto) => $dto->type === TimeSpentType::WORKING)->sum('timeSpent');
        $taskTime->out = $intervals->filter(fn(IntervalDto $dto) => $dto->type === TimeSpentType::OUT)->sum('timeSpent');
        $taskTime->free = $intervals->filter(fn(IntervalDto $dto) => $dto->type === TimeSpentType::FREE)->sum('timeSpent');
        $taskTime->time_spent = $intervals->sum('timeSpent');
        $taskTime->counted = !empty($taskTime->free)
            ? $this->task->estimate_in_minutes * 60
            : round($taskTime->working + $taskTime->out * 0.5);
        $taskTime->save();
        return $this;
    }

    /**
     * @return TaskTime
     */
    public function get(): TaskTime
    {
        return TaskTime::firstOrCreate(['task_id' => $this->task->id]);
    }

    /**
     * Разбиваем по суткам, если задача выполняется в два разных дня
     *
     * @param Collection $logs
     *
     * @return Collection
     */
    private function breakInto(Collection $logs): Collection
    {
        $intervals = new Collection();
        /** @var TaskStatusLog $log */
        foreach ($logs as $log) {
            $start = $log->started_at->clone();
            $finishedAt = $log->finished_at ?? Carbon::now();
            while ($start->format('Y-m-d') !== $finishedAt->format('Y-m-d')) {
                $intervals = $intervals->merge($this->breakIntoWorkingTime($start->clone(), $start->clone()->endOfDay()));
                $start->addDay()->startOfDay();
            }
            $intervals = $intervals->merge($this->breakIntoWorkingTime($start, $finishedAt));
        }
        return $intervals;
    }

    /**
     * @param Carbon $start
     * @param Carbon $end
     *
     * @return Collection
     */
    private function breakIntoWorkingTime(Carbon $start, Carbon $end): Collection
    {
        $intervals = new Collection();
        $type = ProductionCalendarService::getDayType($start);
        if ($type === ProductionCalendarType::FREE) {
            $intervals->push(new IntervalDto($start, $end, TimeSpentType::FREE));
            return $intervals;
        }
        $startOfDay = ProductionCalendarService::getStartOfWorkingDay($start);
        $endOfDay = $type === ProductionCalendarType::WORKING
            ? ProductionCalendarService::getEndOfWorkingDay($end)
            : ProductionCalendarService::getEndOfShortingDay($end);
        if ($start > $endOfDay) {
            $intervals->push(new IntervalDto($start, $end, TimeSpentType::OUT));
            return $intervals;
        }
        if ($end < $startOfDay) {
            $intervals->push(new IntervalDto($start, $end, TimeSpentType::OUT));
            return $intervals;
        }
        if ($start < $startOfDay) {
            $intervals->push(new IntervalDto(
                $start->clone(),
                $startOfDay->clone()->addSeconds(-1),
                    TimeSpentType::OUT)
            );
            $start = $startOfDay->clone();
        }
        if ($end > $endOfDay) {
            $intervals->push(new IntervalDto(
                    $endOfDay->clone()->addSecond(),
                    $end->clone(),
                    TimeSpentType::OUT)
            );
            $end = $endOfDay->clone();
        }
        $intervals->push(new IntervalDto(
                $start,
                $end,
                TimeSpentType::WORKING)
        );
        return $intervals;
    }
}
