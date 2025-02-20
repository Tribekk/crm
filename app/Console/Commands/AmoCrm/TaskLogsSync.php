<?php

namespace App\Console\Commands\AmoCrm;

use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class LeadSync
 *
 * @package App\Console\Commands\AmoCrm
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class TaskLogsSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'task-log-sync';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $tasks = DB::select("SELECT * FROM tasks WHERE id NOT IN (SELECT task_id FROM task_logs)");
        foreach ($tasks as $task) {
            $this->createTaskLog($task);
        }
    }

    /**
     * @param Task $task
     *
     * @return void
     */
    private function createTaskLog($task): void
    {
        $log = new TaskLog();

        $log->message = $task->message;
        $log->task_id = $task->id;
        $log->user_id = $task->author_id;
        $log->type = EventType::IMPORT;
        $log->content = [
            'old' => ['status' => null],
            'new' => ['status' => $task->status]
        ];
        $log->created_at = $task->created_at;
        $log->updated_at = $task->created_at;
        $log->save();
    }
}
