<?php

namespace App\Console\Commands;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Service\TimeSpent\TaskTimeSpentService;
use Illuminate\Console\Command;

class TaskTimesCalculate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'task-times-calculate {id}';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $id = $this->argument('id');
        $task = Task::find($id);
        (new TaskTimeSpentService($task))->calculate();
    }
}
