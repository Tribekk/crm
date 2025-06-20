<?php

namespace App\Jobs\Task;

use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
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
        $debug = "Автоматическое возвращение с обеда: {$this->task->id}" . PHP_EOL;

        if ($this->task->status !== TaskStatus::LUNCH) {
            $debug .= '- задача не в статусе ОБЕД: ' . $this->task->status->value . PHP_EOL;
            $debug .= '- выход' . PHP_EOL;
            Log::channel('task-actions')->debug($debug);
            return;
        }

        $repository = new TaskRepository($this->task);
        $service = new TaskStatusService($repository, new StateManager($repository));

        $debug .= '- инициализация репозитория и сервиса ОК' . PHP_EOL;

        if (ProductionCalendarService::isDayOf()) {
            $debug .= '- конец рабочего дня' . PHP_EOL;
            try {
                $service->pause($this->task, $this->task->responsible_id);
            } catch (UnacceptableStatusException $e) {
                $debug .= '- не удалось поставить на ПАУЗУ:' . PHP_EOL;
                $debug .= $e->getMessage() . PHP_EOL;
                $debug .= '- выход' . PHP_EOL;
                Log::channel('task-actions')->debug($debug);
                return;
            }
            $debug .= '- поставлено на ПАУЗУ' . PHP_EOL;
            $debug .= '- выход' . PHP_EOL;
            Log::channel('task-actions')->debug($debug);
            return;
        }

        try {
            $service->start($this->task, $this->task->responsible_id);
        } catch (UnacceptableStatusException $e) {
            $debug .= '- не удалось отправить В РАБОТУ:' . PHP_EOL;
            $debug .= $e->getMessage() . PHP_EOL;
            $debug .= '- выход' . PHP_EOL;
            Log::channel('task-actions')->debug($debug);
            return;
        }
        $debug .= '- отправлена В РАБОТЕ' . PHP_EOL;
        $debug .= '- выход' . PHP_EOL;
        Log::channel('task-actions')->debug($debug);
    }
}
