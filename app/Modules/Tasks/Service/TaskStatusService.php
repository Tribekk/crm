<?php

namespace App\Modules\Tasks\Service;

use App\Jobs\Task\StartAfterLunchJob;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use App\Modules\Tasks\Service\TimeSpent\TaskTimeSpentService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

readonly class TaskStatusService
{
    public function __construct(
        private TaskRepository     $taskRepository,
        private StateManager       $stateManager
    )
    {
    }

    /**
     * Новая
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function new(Task $task, string $userId): void
    {
        DB::beginTransaction();
        Log::channel('task-actions')->debug('Смена статуса на "Новая": ' . $task->id);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        $this->stateManager->new($task, $userId);
        TasksDateService::ready($task);
        PlannedDateManager::recalculate($task->responsible_id);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная смена статуса на "Новая": ' . $task->id);
        NotificationManager::send($task);
    }

    /**
     * Готова к работе
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function ready(Task $task, string $userId): void
    {
        $previousStatus = $task->status;
        DB::beginTransaction();
        Log::channel('task-actions')
            ->debug('Смена статуса на "Готова к работе": ' . $task->id);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        $this->stateManager->ready($task, $userId);
        TasksDateService::ready($task);
        if ($previousStatus === TaskStatus::RETURNED) {
            $this->taskRepository->setResponsible($task, collect($task->user_chain)->last());
        }
        PlannedDateManager::recalculate($task->responsible_id);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная смена статуса на "Готова к работе": ' . $task->id);
        NotificationManager::send($task);
    }

    /**
     * Старт
     *
     * @param Task        $task
     * @param string      $userId
     * @param string|null $message
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function start(Task $task, string $userId, ?string $message = null): void
    {
        DB::beginTransaction();
        Log::channel('task-actions')
            ->debug('Смена статуса на "В работе": ' . $task->id);
        if ($task->status === TaskStatus::READY) {
            PlannedDateManager::recalculate($task->responsible_id);
        } elseif ($task->status === TaskStatus::LUNCH) {
            PlannedDateManager::endLunch($task);
            PlannedDateManager::recalculate($task->responsible_id);
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        $this->stateManager->start($task, $userId);
        TasksDateService::start($task);
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная смена статуса на "В работе": ' . $task->id);
        NotificationManager::send($task);
    }

    /**
     * Выполнить задачу.
     *
     * @param Task        $task
     * @param string      $userId
     * @param string|null $message
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function finish(Task $task, string $userId, ?string $message = null): void
    {
        DB::beginTransaction();
        Log::channel('task-actions')
            ->debug('Смена статуса на "Завершена": ' . $task->id);
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        $this->stateManager->finish($task, $userId);
        TasksDateService::finish($task);
        PlannedDateManager::recalculate($task->responsible_id);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная смена статуса на "Завершена": ' . $task->id);
        NotificationManager::send($task);
    }

    /**
     * Пауза.
     *
     * @param Task        $task
     * @param string      $userId
     * @param string|null $message
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function pause(Task $task, string $userId, ?string $message = null): void
    {
        DB::beginTransaction();
        Log::channel('task-actions')
            ->debug('Смена статуса на "Пауза": ' . $task->id);
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        if ($task->status === TaskStatus::LUNCH) {
            PlannedDateManager::endLunch($task);
            PlannedDateManager::recalculate($task->responsible_id);
        }
        $this->stateManager->pause($task, $userId);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная статуса на "Пауза": ' . $task->id);
        NotificationManager::send($task);
    }

    /**
     * Обед.
     *
     * @param Task        $task
     * @param string      $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function lunch(Task $task, string $userId): void
    {
        DB::beginTransaction();
        Log::channel('task-actions')
            ->debug('Смена статуса на "Обед": ' . $task->id);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        $this->stateManager->lunch($task, $userId);
        PlannedDateManager::startLunch($task);
        PlannedDateManager::recalculate($task->responsible_id);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная смена статуса на "Обед": ' . $task->id);
        // Автоматическое возвращение с обеда
        $job = (new StartAfterLunchJob($task))
            ->onQueue('high')
            ->delay(Carbon::now()->addSeconds(Config::get('work-process.lunch-duration')));
        dispatch($job);
        Log::channel('task-actions')
            ->debug("Должно вернуться с обеда ({$task->id}) в " . Carbon::now()->addSeconds(Config::get('work-process.lunch-duration'))->format('d.m.Y H:i:s'));
        NotificationManager::send($task);
    }

    /**
     * Возврат
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function return(Task $task, string $userId): void
    {
        DB::beginTransaction();
        Log::channel('task-actions')
            ->debug('Смена статуса на "Возвращена": ' . $task->id);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        $this->stateManager->return($task, $userId);
        $this->taskRepository->setResponsible($task, $task->author_id);
        PlannedDateManager::recalculate($task->responsible_id);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная смена статуса на "Возвращена": ' . $task->id);
        NotificationManager::send($task);
    }

    /**
     * Не актуально
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function notRelevant(Task $task, string $userId): void
    {
        DB::beginTransaction();
        Log::channel('task-actions')
            ->debug('Смена статуса на "Не актуальна": ' . $task->id);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        $this->stateManager->notRelevant($task, $userId);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная смена статуса на "Не актуальна": ' . $task->id);
        NotificationManager::send($task);
    }

    /**
     * На проверке
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function check(Task $task, string $userId): void
    {
        DB::beginTransaction();
        Log::channel('task-actions')
            ->debug('Смена статуса на "Проверка": ' . $task->id);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        $this->stateManager->check($task, $userId);
        PlannedDateManager::recalculate($task->responsible_id);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная смена статуса на "Проверка": ' . $task->id);
        NotificationManager::send($task);
    }

    /**
     * Проверена
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function verified(Task $task, string $userId): void
    {
        DB::beginTransaction();
        Log::channel('task-actions')
            ->debug('Смена статуса на "Проверена": ' . $task->id);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        $this->stateManager->verified($task, $userId);
        PlannedDateManager::recalculate($task->responsible_id);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная смена статуса на "Проверена": ' . $task->id);
        NotificationManager::send($task);
        if (ProductionCalendarService::isDayOf()) {
            $this->pause($task, $userId);
        }
    }
}
