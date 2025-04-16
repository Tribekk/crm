<?php

namespace App\Console\Commands\Test;

use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Source\AmoCrm\AmoCrmSource;
use Carbon\Carbon;
use Illuminate\Console\Command;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test-case';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $source = new AmoCrmSource();
        $tasks = Task::whereNull('finish_date')
            ->where('status', TaskStatus::FINISHED->value)
            ->whereNotNull('amo_crm_id')
            ->where('created_at', '>', '2025-01-01 00:00:00')
            ->get();
        $count = $tasks->count();
        foreach ($tasks as $i => $task) {
            if (empty($amoCrmTask->id ?? null)) {
                continue;
            }
            $amoCrmTask = $source->getTask($task->amo_crm_id);
            $updatedAt = $amoCrmTask->updated_at ?? $amoCrmTask->created_at ?? null;
            if (empty($updatedAt)) {
                $this->warn($amoCrmTask->id);
                continue;
            }
            $task->finish_date = Carbon::createFromTimestamp($updatedAt, 'Europe/Moscow');
            $task->save();
            $this->line(($i + 1) . " / " . $count);
        }
    }
}
