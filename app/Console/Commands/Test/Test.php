<?php

namespace App\Console\Commands\Test;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskTime;
use App\Modules\Tasks\Models\TaskWorkLog;
use App\Modules\Tasks\Service\TimeSpent\TaskTimeSpentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $logs = DB::select("SELECT * FROM task_work_logs WHERE user_id != (SELECT responsible_id FROM tasks WHERE tasks.id = task_work_logs.task_id)");
        foreach ($logs as $log) {
            $before = TaskTime::where('task_id', $log->task_id)->first();
            TaskWorkLog::find($log->id)->delete();
            $after = (new TaskTimeSpentService(Task::find($log->task_id)))->calculate()->get();
            Log::debug("TASK " . $log->task_id . ' RECALCULATE' . PHP_EOL, [
                'before' => $before,
                'after' => $after
            ]);
        }
    }
}
