<?php

namespace Modules\AmoCrmSync;

use App\Models\TaskType;
use App\Models\User;
use App\Modules\Crm\Enums\AmoCrmMapper;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\ChangeResponsibleDto;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\TaskResponsibleChanged;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use App\Modules\Tasks\Service\PlannedDateManager;
use App\Modules\Tasks\Service\StateManager;
use App\Modules\Tasks\Service\TasksService;
use App\Modules\Tasks\Service\TaskStatusService;
use App\Source\AmoCrm\AmoCrmSource;
use App\Source\Telegram\TelegramSource;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\AmoCrmSync\Dto\TaskDto;
use Modules\AmoCrmSync\Helper\AmoCrmSyncHelper;

/**
 * Class LeadSyncService
 *
 * @package Modules\AmoCrmSync
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class TaskSyncService
{
    private AmoCrmSource $source;

    public function __construct(
        private readonly Carbon $from,
        private readonly Carbon|null $to,
        private readonly bool $isOnlyNew = false
    )
    {
        $this->source = new AmoCrmSource();
    }

    /**
     * @return void
     */
    public function start(): void
    {
        $page = 1;
        do {
            $filter = [
                'updated_at' => ['from' => $this->from->timestamp],
                'entity_type' => 'leads',
            ];
            if (!empty($this->to)) {
                $filter['updated_at']['to'] = $this->to->timestamp;
            }
            $response = $this->source->getTasks([
                'filter' => $filter,
                'order' => ['created_at' => ['desc']],
                'page' => $page
            ]);
            $tasks = collect($response->_embedded->tasks ?? []);
            Log::channel('task-sync')->info('Запрос задач с '
                . $this->from->timestamp
                . ($this->to ? (' по ' . $this->to->timestamp) : '')
                . ', страница ' . $page . ': '
                . $tasks->count()
            );
            $this->parseTasks($tasks);
            $page += 1;
        } while ($tasks->count() >= 250);
    }

    /**
     * @param Collection $tasks
     *
     * @return void
     */
    private function parseTasks(Collection $tasks): void
    {
        foreach ($tasks as $task) {
            $dto = $this->toDto($task);
            if (is_null($dto)) {
                continue;
            }
            $task = Task::where('amo_crm_id', $dto->amo_crm_id)->first();
            if ($task && $this->isOnlyNew) {
                Log::channel('task-sync')->info("TASK EXISTS: $dto->amo_crm_id");
                continue;
            }
            if (!$task) {
                $this->create($dto);
                continue;
            }
            $this->update($task, $dto);
        }
    }

    private function update(Task $task, TaskDto $dto): void
    {
        if ($task->status->value !== $dto->status) {
            if ($dto->status === TaskStatus::READY->value) {
                if ($task->status === TaskStatus::NEW) {
                    $task->status = TaskStatus::READY;
                    $task->save();
                    Log::channel('task-sync')
                        ->info("TASK STATUS CHANGE ({$task->status->value} => {$dto->status}): " . $task->id);
                }
            }
            if ($dto->title === 'Возврат') {
                if ($task->status === TaskStatus::NEW) {
                    $task->stackEvent(new TaskStatusChanged($task, $task->responsible_id));
                    $task->status = TaskStatus::RETURNED;
                    $task->save();
                    Log::channel('task-sync')
                        ->info("TASK STATUS CHANGE ({$task->status->value} => Возврат): " . $task->id);
                } elseif (in_array($task->status,[TaskStatus::READY, TaskStatus::PAUSED, TaskStatus::EXECUTING])) {
                    $repository = new TaskRepository($task);
                    $service = new TaskStatusService($repository, new StateManager($repository));
                    try {
                        Log::channel('task-sync')
                            ->info("TASK STATUS CHANGE ({$task->status->value} => Возврат): " . $task->id);
                        $service->return($task, $task->responsible_id);
                    } catch (UnacceptableStatusException $exception) {
                        Log::channel('task-sync')->info('TASK STATUS CHANGE FAIL: ' . $task->id, [
                            'exception' => $exception->getMessage()
                        ]);
                    }
                }
            } elseif ($task->status === TaskStatus::RETURNED) {
                $repository = new TaskRepository($task);
                $service = new TaskStatusService($repository, new StateManager($repository));
                try {
                    Log::channel('task-sync')
                        ->info("TASK STATUS CHANGE ({$task->status->value} => Готова к работе): " . $task->id);
                    $service->ready($task, $task->author_id);
                } catch (UnacceptableStatusException $exception) {
                    Log::channel('task-sync')->info('TASK STATUS CHANGE FAIL: ' . $task->id, [
                        'exception' => $exception->getMessage()
                    ]);
                }
            }
            try {
                if ($dto->status === TaskStatus::FINISHED->value) {
                    $repository = new TaskRepository($task);
                    $service = new TaskStatusService($repository, new StateManager($repository));
                    if ($task->status === TaskStatus::EXECUTING) {
                        Log::channel('task-sync')
                            ->info("TASK STATUS CHANGE ({$task->status->value} => {$dto->status}): " . $task->id);
                        $service->finish($task, $task->responsible_id, 'Автоматически закрыта: синхронизация с АМО');
                    }
                    if (
                        $task->status === TaskStatus::PAUSED
                        || $task->status === TaskStatus::VERIFIED
                        || $task->status === TaskStatus::READY
                        || $task->status === TaskStatus::LUNCH
                    ) {
                        Log::channel('task-sync')
                            ->info("TASK STATUS CHANGE ({$task->status->value} => {$dto->status}): " . $task->id);
                        $service->start($task, $task->responsible_id, 'Автоматически взята в работу и закрыта: синхронизация с АМО');
                        $service->finish($task, $task->responsible_id, 'Автоматически закрыта: синхронизация с АМО');
                    }
                    if ($task->status === TaskStatus::RETURNED || $task->status === TaskStatus::NEW) {
                        Log::channel('task-sync')
                            ->info("TASK STATUS CHANGE ({$task->status->value} => {$dto->status}): " . $task->id);
                        $service->ready($task, $task->responsible_id);
                        $service->start($task, $task->responsible_id, 'Автоматически взята в работу и закрыта: синхронизация с АМО');
                        $service->finish($task, $task->responsible_id, 'Автоматически закрыта: синхронизация с АМО');
                    }
                    if ($task->status === TaskStatus::CHECK) {
                        Log::channel('task-sync')
                            ->info("TASK STATUS CHANGE ({$task->status->value} => {$dto->status}): " . $task->id);
                        $service->verified($task, $task->responsible_id);
                        $service->start($task, $task->responsible_id, 'Автоматически взята в работу и закрыта: синхронизация с АМО');
                        $service->finish($task, $task->responsible_id, 'Автоматически закрыта: синхронизация с АМО');
                    }
                }
            } catch (UnacceptableStatusException $exception) {
                Log::channel('task-sync')->info('TASK STATUS CHANGE FAIL: ' . $task->id, [
                    'exception' => $exception->getMessage()
                ]);
            }
        }
        if ($task->responsible_id !== $dto->responsible_id) {
            if (env('ADMIN_TG_ID', null) && $task->status === TaskStatus::EXECUTING) {
                TelegramSource::send(
                    env('ADMIN_TG_ID', null),
                    'AMO CRM: смена исполнителя, необходима проверка ' . $task->id . PHP_EOL
                    . 'было: ' . $task->responsible_id . PHP_EOL
                    . 'стало: ' . $dto->responsible_id
                );
            }

            $changeResponsibleDto = new ChangeResponsibleDto();
            $user = new \App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\Partials\User();
            $user->id = $dto->responsible_id;
            $changeResponsibleDto->responsibleUser = $user;
            $changeResponsibleDto->userId = $dto->author_id;

            DB::beginTransaction();
            $previousResponsibleId = $task->responsible_id;
            $task->stackEvent(new TaskResponsibleChanged($task, $changeResponsibleDto));
            TasksService::cleanTaskTimes($task);
            $repository = new TaskRepository($task);
            if ($task->status === TaskStatus::EXECUTING) {
                $service = new TaskStatusService($repository, new StateManager($repository));
                $service->ready($task, $changeResponsibleDto->userId);
            }
            $repository->changeResponsible($task, $changeResponsibleDto);
            if ($task->estimate_in_minutes) {
                if ($task->status === TaskStatus::NEW) {
                    $service = new TaskStatusService($repository, new StateManager($repository));
                    $service->ready($task, $changeResponsibleDto->userId);
                }
            }
            PlannedDateManager::recalculate($previousResponsibleId);
            DB::commit();

            Log::channel('task-sync')
                ->info("TASK RESPONSIBLE CHANGE: " . $task->id);
        }
        if (
            $task->type_id !== $dto->type_id
            || $task->responsible_date !== $dto->responsible_date
            || $task->finish_date !== $dto->finish_date
            || $task->responsible_curator_id !== $dto->responsible_curator_id
            || $task->updated_at !== $dto->updated_at
            || $task->estimate_in_minutes !== $dto->estimate_in_minutes
            || $task->amo_crm_updated_at !== $dto->amo_crm_updated_at
        ) {
            $task->type_id = $dto->type_id;
            $task->title = $dto->title;
            $task->message = $dto->message;
            $task->author_id = $dto->author_id;
            $task->author_leader_id = $dto->author_leader_id;
            $task->responsible_curator_id = $dto->responsible_curator_id;
            $task->is_viewed_by_responsible_user = $dto->is_viewed_by_responsible_user;
            $task->is_viewed_by_author = $dto->is_viewed_by_author;
            $task->planned_date = $dto->planned_date;
            $task->responsible_date = $dto->responsible_date;
            $task->finish_date = $dto->finish_date;
            $task->created_at = $dto->created_at;
            $task->updated_at = $dto->updated_at;
            if (
                $task->estimate_in_minutes !== $dto->estimate_in_minutes
                && !empty($dto->estimate_in_minutes)
            ) {
                $task->estimate_in_minutes = $dto->estimate_in_minutes;
            }
            $task->user_chain = $dto->user_chain;
            $task->taskable_id = $dto->taskable_id;
            $task->taskable_type = $dto->taskable_type;
            $task->amo_crm_id = $dto->amo_crm_id;
            $task->amo_crm_updated_at = $dto->amo_crm_updated_at;
            $task->save();
            Log::channel('task-sync')->info('TASK UPDATE: ' . $task->id, [
                'dto' => $dto
            ]);
        }
        if (empty($dto->comment)) {
            return;
        }
        $comment = CrmComment::where('message', $dto->comment)
            ->where('commentable_type', Task::class)
            ->where('commentable_id', $task->id)
            ->first();
        if ($comment) {
            return;
        }
        CrmComment::create([
            'user_id' => $dto->responsible_id,
            'message' => $dto->comment,
            'commentable_type' => Task::class,
            'commentable_id' => $task->id,
            'created_at' => $dto->updated_at,
            'updated_at' => $dto->updated_at,
            'created_by' => $dto->responsible_id,
            'updated_by' => $dto->responsible_id,
        ]);
    }

    private function create(TaskDto $dto): void
    {
        $task = Task::create([
            'status' => $dto->status,
            'type_id' => $dto->type_id,
            'title' => $dto->title,
            'message' => $dto->message,
            'author_id' => $dto->author_id,
            'author_leader_id' => $dto->author_leader_id,
            'responsible_id' => $dto->responsible_id,
            'responsible_curator_id' => $dto->responsible_curator_id,
            'is_viewed_by_responsible_user' => $dto->is_viewed_by_responsible_user,
            'is_viewed_by_author' => $dto->is_viewed_by_author,
            'planned_date' => $dto->planned_date,
            'responsible_date' => $dto->responsible_date,
            'finish_date' => $dto->finish_date,
            'created_at' => $dto->created_at,
            'updated_at' => $dto->updated_at,
            'estimate_in_minutes' => $dto->estimate_in_minutes,
            'user_chain' => $dto->user_chain,
            'taskable_id' => $dto->taskable_id,
            'taskable_type' => $dto->taskable_type,
            'amo_crm_id' => $dto->amo_crm_id,
            'amo_crm_updated_at' => $dto->amo_crm_updated_at,
        ]);
        $this->createTaskLog($task);
        Log::channel('task-sync')->info('TASK CREATED: ' . $task->id, [
            'dto' => $dto
        ]);
        if (empty($dto->comment)) {
            return;
        }
        CrmComment::create([
            'user_id' => $dto->responsible_id,
            'message' => $dto->comment,
            'commentable_type' => Task::class,
            'commentable_id' => $task->id,
            'created_at' => $dto->updated_at,
            'updated_at' => $dto->updated_at,
            'created_by' => $dto->responsible_id,
            'updated_by' => $dto->responsible_id,
        ]);
    }

    private function toDto(mixed $task): ?TaskDto
    {
        $createdAt = $task->created_at ? Carbon::createFromTimestamp($task->created_at, 'Europe/Moscow') : Carbon::now();
        $updatedAt = $task->updated_at ? Carbon::createFromTimestamp($task->updated_at, 'Europe/Moscow') : $createdAt;
        $completeTill = $task->complete_till ? Carbon::createFromTimestamp($task->complete_till, 'Europe/Moscow') : $createdAt;

        $taskType = $this->getTaskType($task->task_type_id);
        if (!$taskType) {
            return null;
        }

        $deal = CrmDeal::where('amo_crm_id', $task->entity_id)->first();
        if (!$deal) {
            Log::channel('task-sync')->info('TASK FAIL: ' . $task->id, [
                'leadAmoCrmId' => $task->entity_id
            ]);
            return null;
        }

        $dto = new TaskDto();
        $dto->taskable_type = CrmDeal::class;
        $dto->taskable_id = $deal->id;
        $dto->amo_crm_id = $task->id;
        $dto->amo_crm_updated_at = $updatedAt;
        $dto->created_at = $createdAt;
        $dto->updated_at = $updatedAt;
        $dto->type_id = $taskType->id;
        $dto->title = $taskType->title;
        $dto->message = $task->text ?? $taskType->title ?? 'нет описания задачи';
        $dto->planned_date = $completeTill;
        $dto->estimate_in_minutes = AmoCrmMapper::getTaskEstimateInMinutes($task->task_type_id);
        $dto->status = $task->is_completed ? TaskStatus::FINISHED->value : TaskStatus::NEW->value;
        if (!empty($dto->estimate_in_minutes) && !$task->is_completed) {
            $dto->status = TaskStatus::READY->value;
        }
        if ($task->is_completed) {
            $dto->responsible_date = $createdAt;
            $dto->finish_date = $updatedAt;
        }

        $updatedBy = AmoCrmSyncHelper::getOrCreateUser($task->updated_by);
        $createdBy = AmoCrmSyncHelper::getOrCreateUser($task->created_by) ?? $updatedBy;
        $responsibleUser = AmoCrmSyncHelper::getOrCreateUser($task->responsible_user_id);
        if (empty($updatedBy) || empty($responsibleUser)) {
            return null;
        }

        $dto->author_id = $createdBy->id;
        $dto->author_leader_id = $createdBy->department->leader_user_id ?? null;
        $dto->responsible_id = $responsibleUser->id;
        $dto->responsible_curator_id = $this->getCuratorId($createdBy, $responsibleUser);
        $dto->user_chain = [$dto->author_id];
        if ($updatedBy->id !== $dto->author_id) {
            $dto->user_chain[] = $updatedBy->id;
            if ($dto->responsible_id !== $updatedBy->id) {
                $dto->user_chain[] = $dto->responsible_id;
            }
        } else {
            $dto->user_chain[] = $dto->responsible_id;
        }

        if ($task->result->text ?? null) {
            $dto->comment = $task->result->text;
        }

        return $dto;
    }

    private function getTaskType(int $typeId): TaskType|null
    {
        $type = TaskType::where('amo_crm_id', $typeId)->first();
        if ($type) {
            return $type;
        }
        $title = AmoCrmMapper::getTaskTypeTitle($typeId);
        if (empty($title)) {
            // Log::channel('task-sync')->info('- UNKNOWN TASK TYPE: ' . $typeId);
            return null;
        }
        $type = TaskType::where('title', $title)->first();
        if ($type) {
            $type->amo_crm_id = $typeId;
            $type->save();
            return $type;
        }
        return TaskType::create([
            'title' => $title,
            'amo_crm_id' => $typeId,
        ]);
    }

    /**
     * @param Task $task
     *
     * @return void
     */
    private function createTaskLog(Task $task): void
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

    /**
     * @param User $author
     * @param User $responsible
     *
     * @return string|null
     */
    private function getCuratorId(User $author, User $responsible): string|null
    {
        // Если отдел Боровкой Тани, или Тришина Миши или автор - Кашкарова Наталья
        // Куратор: Корепина Екатерина
        if (
            $author->department_id === '9e031350-89f1-4e18-acff-4bee3505bd44' // Боровкова Таня
            || $author->department_id === '9e5d9513-2525-40f9-8820-ad3d85f7eab2' // Тришин Миша
            || $author->id === '019482c1-f70e-718c-854f-5471100e5035' // Кашкарова Наталья
        ) {
            return '0194bc09-12c3-733b-b1c5-4436b09aabb6';
        }
        // Если отдел Ральниковой Дарьи
        // Куратор: Широких Мария
        if (
            $author->department_id === '9e5d9a70-e4f2-4021-be2f-bf65668f4f41' // Ральникова Дарья
        ) {
            return '0194bc29-c0f1-7337-a842-b63af499472f';
        }
        // Если отдел Лосевой Юлии или Шпортало Анастасии
        // Куратор: Захарова
        if (
            $author->department_id === '9e03134c-e887-48e3-9795-10d4ca3256d4' // Лосева Юля
            || $author->department_id === '9e031346-2313-462a-b2e5-5c8f8ff53285' // Шпортало Анастасия
        ) {
            return '0194bc29-8ba5-706a-bd83-cf12ff879e70';
        }
        return $responsible->curator_id ?? null;
    }
}
