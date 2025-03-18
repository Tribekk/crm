<?php

namespace App\Console\Commands;

use App\Jobs\Task\StartAfterLunchJob;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\StateManager;
use App\Modules\Tasks\Service\TaskStatusService;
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
        $id = '9e6bd9bc-5dad-4b1b-85fa-48939f4fd6ac';
        /** @var Task $task */
        $task = Task::find($id);

        $repository = new TaskRepository($task);
        $service = new TaskStatusService($repository, new StateManager($repository));

        $service->start($task, $task->responsible_id, 'Автоматически взята в работу: синхронизация с АМО');
        $service->finish($task, $task->responsible_id, 'Автоматически закрыта: синхронизация с АМО');
    }
}
