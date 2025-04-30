<?php

namespace App\Console\Commands;

use App\Modules\Personnel\Enums\ProductionCalendarType;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Service\TaskStatusService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskAutoPause extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'task-auto-pause {--short}';

    public function __construct(private readonly TaskStatusService $service)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $type = ProductionCalendarService::getDayType();
        Log::channel('task-actions')
            ->debug('Конец рабочего дня: ' . Carbon::now()->format('d.m.Y H:i:s') . ' ; тип ' . $type->getTitle());
        if ($this->option('short') && $type !== ProductionCalendarType::SHORT) {
            Log::channel('task-actions')->debug('отмена - день не сокращенный');
            return;
        }
        if (!$this->option('short') && $type !== ProductionCalendarType::WORKING) {
            Log::channel('task-actions')->debug('отмена - день не рабочий');
            return;
        }
        $tasks = DB::select("SELECT tasks.id
            FROM tasks
            JOIN model_has_roles ON model_has_roles.model_id = tasks.responsible_id
            JOIN role_has_permissions ON role_has_permissions.role_id = model_has_roles.role_id
            JOIN permissions ON permissions.id = role_has_permissions.permission_id
            WHERE (status = 'EXECUTING' OR status = 'VERIFIED') AND permissions.name = 'task.useAutoPause'");
        foreach ($tasks as $item) {
            /** @var Task $task */
            $task = Task::find($item->id);
            $this->service->pause($task, $task->responsible_id);
            Log::channel('task-actions')
                ->debug('Автоматическая смена статуса на "Пауза": ' . $task->id);
        }
    }
}
