<?php

namespace App\Modules\Tasks\Service;

use App\Jobs\Task\StartAfterLunchJob;
use App\Models\User;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskCheckLog;
use App\Modules\Tasks\Models\TaskLunchLog;
use App\Modules\Tasks\Models\TaskPauseLog;
use App\Modules\Tasks\Models\TaskWorkLog;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use App\Modules\Tasks\Service\TaskActionService\TaskCheckLogService;
use App\Modules\Tasks\Service\TaskActionService\TaskLunchLogService;
use App\Modules\Tasks\Service\TaskActionService\TaskPauseLogService;
use App\Modules\Tasks\Service\TaskActionService\TaskWorkLogService;
use App\Modules\Tasks\Service\TimeSpent\TaskTimeSpentService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

readonly class TaskStatusService
{
    private TaskWorkLogService $taskWorkLogService;
    private TaskPauseLogService $taskPauseLogService;
    private TaskCheckLogService $taskCheckLogService;
    private TaskLunchLogService $taskLunchLogService;
    public function __construct(
        private TaskRepository     $taskRepository,
        private StateManager       $stateManager
    )
    {
        $this->taskWorkLogService = new TaskWorkLogService(new TaskWorkLog());
        $this->taskPauseLogService = new TaskPauseLogService(new TaskPauseLog());
        $this->taskCheckLogService = new TaskCheckLogService(new TaskCheckLog());
        $this->taskLunchLogService = new TaskLunchLogService(new TaskLunchLog());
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
        $this->stateManager->ready($task);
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
        if ($task->status === TaskStatus::PAUSED) {
            if (!$this->taskPauseLogService->finish($task, $userId)) {
                Log::channel('task-actions')
                    ->error('Не удалось найти запись о постановки задачи на паузу: ' . $task->id);
                throw new UnacceptableStatusException('Не удалось найти запись о постановки задачи на паузу');
            }
        } elseif ($task->status === TaskStatus::READY) {
            PlannedDateManager::recalculate($task->responsible_id);
        } elseif ($task->status === TaskStatus::LUNCH) {
            if (!$this->taskLunchLogService->finish($task, $userId)) {
                Log::channel('task-actions')
                    ->error('Не удалось найти запись о начале обеда: ' . $task->id);
                throw new UnacceptableStatusException('Не удалось найти запись о начале обеда');
            }
            PlannedDateManager::endLunch($task);
            PlannedDateManager::recalculate($task->responsible_id);
        }
        if ($task->status !== TaskStatus::VERIFIED && !$this->taskWorkLogService->start($task, $userId)) {
            Log::channel('task-actions')
                ->error('Не удалось сделать запись о старте задачи: ' . $task->id);
            throw new UnacceptableStatusException('Не удалось сделать запись о старте задачи');
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        $this->stateManager->start($task);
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
        $this->stateManager->finish($task);
        if (User::find($userId)->hasPermissionTo('task.useTimer') && !$this->taskWorkLogService->finish($task, $userId)) {
            Log::channel('task-actions')
                ->error('Не удалось найти запись о старте задачи: ' . $task->id);
            throw new UnacceptableStatusException('Не удалось найти запись о старте задачи');
        }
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
        if ($task->status === TaskStatus::EXECUTING || $task->status === TaskStatus::VERIFIED) {
            if (!$this->taskWorkLogService->finish($task, $userId)) {
                Log::channel('task-actions')
                    ->error('Не удалось найти запись о старте задачи: ' . $task->id);
                throw new UnacceptableStatusException('Не удалось найти запись о старте задачи');
            }
        } elseif ($task->status === TaskStatus::LUNCH) {
            if (!$this->taskLunchLogService->finish($task, $userId)) {
                Log::channel('task-actions')
                    ->error('Не удалось найти запись о начале обеда: ' . $task->id);
                throw new UnacceptableStatusException('Не удалось найти запись о начале обеда');
            }
            PlannedDateManager::endLunch($task);
            PlannedDateManager::recalculate($task->responsible_id);
        }
        $this->stateManager->pause($task);
        if (!$this->taskPauseLogService->start($task, $userId)) {
            Log::channel('task-actions')
                ->error('Не удалось сделать запись о постановки задачи на паузу: ' . $task->id);
            throw new UnacceptableStatusException('Не удалось сделать запись о постановки задачи на паузу');
        }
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
        $this->stateManager->lunch($task);
        if (!$this->taskWorkLogService->finish($task, $userId)) {
            Log::channel('task-actions')
                ->error('Не удалось найти запись о старте задачи: ' . $task->id);
            throw new UnacceptableStatusException('Не удалось найти запись о старте задачи');
        }
        if (!$this->taskLunchLogService->start($task, $userId)) {
            Log::channel('task-actions')
                ->error('Не удалось сделать запись о начале обеда: ' . $task->id);
            throw new UnacceptableStatusException('Не удалось сделать запись о начале обеда');
        }
        PlannedDateManager::startLunch($task);
        PlannedDateManager::recalculate($task->responsible_id);
        (new TaskTimeSpentService($task))->calculate();
        DB::commit();
        Log::channel('task-actions')
            ->debug('Успешная статуса на "Обед": ' . $task->id);
        // Автоматическое возвращение с обеда
        $job = (new StartAfterLunchJob($task))
            ->delay(Carbon::now()->addSeconds(Config::get('work-process.lunch-duration')));
        dispatch($job);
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
        $previousStatus = $task->status;
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        $this->stateManager->return($task);
        $this->taskRepository->setResponsible($task, $task->author_id);
        if ($previousStatus === TaskStatus::EXECUTING && !$this->taskWorkLogService->finish($task, $userId)) {
            Log::channel('task-actions')
                ->error('Не удалось найти запись о старте задачи: ' . $task->id);
            throw new UnacceptableStatusException('Не удалось найти запись о старте задачи');
        }
        if ($previousStatus === TaskStatus::PAUSED && !$this->taskPauseLogService->finish($task, $userId)) {
            Log::channel('task-actions')
                ->error('Не удалось найти запись о постановки задачи на паузу: ' . $task->id);
            throw new UnacceptableStatusException('Не удалось найти запись о постановки задачи на паузу');
        }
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
        $this->stateManager->notRelevant($task);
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
        $this->stateManager->check($task);
        if (!$this->taskCheckLogService->start($task, $userId)) {
            Log::channel('task-actions')
                ->error('Не удалось сделать запись о начале проверки задачи: ' . $task->id);
            throw new UnacceptableStatusException('Не удалось сделать запись о начале проверки задачи');
        }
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
        $this->stateManager->verified($task);
        if (!$this->taskCheckLogService->finish($task, $userId)) {
            Log::channel('task-actions')
                ->error('Не удалось найти запись о начале проверки задачи: ' . $task->id);
            throw new UnacceptableStatusException('Не удалось найти запись о начале проверки задачи');
        }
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
