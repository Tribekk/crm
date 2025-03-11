<?php

namespace App\Console\Commands;

use App\Modules\Tasks\Models\Task;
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
        $id = '9e65f130-2cd3-4823-a447-81ee23112b8e';
        /** @var Task $task */
        $task = Task::find($id);
        $service = new TaskTimeSpentService($task);
        $service->calculate();
        dd($service->get());
    }
}
