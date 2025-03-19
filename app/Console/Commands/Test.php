<?php

namespace App\Console\Commands;

use App\Jobs\Task\StartAfterLunchJob;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\StateManager;
use App\Modules\Tasks\Service\TaskStatusService;
use App\Modules\Tasks\Service\TimeSpent\TaskTimeSpentService;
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
        $id = '9e779033-f30d-4b15-bb15-51df4f434589';
        /** @var Task $task */
        $task = Task::find($id);

        $service = new TaskTimeSpentService($task);
        $service->calculate();
    }
}
