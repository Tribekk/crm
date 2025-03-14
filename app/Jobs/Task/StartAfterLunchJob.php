<?php

namespace App\Jobs\Task;

use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\StateManager;
use App\Modules\Tasks\Service\TaskStatusService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class StartAfterLunchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly Task $task
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->task->status !== TaskStatus::LUNCH) {
            return;
        }
        Log::channel('task-actions')
            ->debug('Автоматическое возвращение с обеда: ' . $this->task);
        $repository = new TaskRepository($this->task);
        $service = new TaskStatusService($repository, new StateManager($repository));
        $service->start($this->task, $this->task->responsible_id);
        Log::channel('task-actions')
            ->debug('Автоматическое возвращение с обеда успешно завершено: ' . $this->task);
    }
}
