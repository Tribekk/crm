<?php

namespace App\Modules\Tasks\Repository;

use App\Models\User;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
use App\Modules\Crm\Models\CrmDealCommission;
use App\Modules\Tasks\Dto\Request\Create\CreateTaskDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeEstimate\ChangeEstimateDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeHasError\ChangeHasErrorDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeIsUrgency\ChangeIsUrgencyDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeMessage\ChangeMessageDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\ChangeResponsibleDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeTaskType\ChangeTypeDto;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use App\Modules\Tasks\Models\TaskStatusLog;
use App\Modules\Tasks\Models\TaskTime;
use App\Repository\BaseAbstract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class TaskRepository extends BaseAbstract
{
    public function __construct(Task $task)
    {
        parent::__construct($task);
    }

    public function get(Task $task): Task
    {
        return $task->load(['author', 'responsibleUser', 'responsibleCuratorUser', 'type', 'times']);
    }

    public function create(CreateTaskDto $dto, ?Model $model = null): Task
    {
        $task = new Task();

        $task->title = $dto->title;
        $task->message = $dto->message;
        $task->type_id = $dto->typeId;
        $task->author_id = $dto->authorId;
        $task->author_leader_id = $task->author->department->leader_user_id ?? null;
        $task->responsible_id = $dto->responsibleId;
        $task->planned_date = $dto->plannedDate;
        $task->status = TaskStatus::NEW;
        $task->taskable_type = is_null($model) ? User::class : get_class($model);
        $task->taskable_id = is_null($model) ? $dto->responsibleId : $model->getAttribute('id');
        $task->is_viewed_by_responsible_user = $dto->authorId === $dto->responsibleId;
        $task->user_chain = [$dto->authorId, $dto->responsibleId];
        if ($task->author->isCurator()) {
            $task->responsible_curator_id = $task->author->id;
        }
        $task->save();

        return $task;
    }

    public function changeMessage(Task $task, ChangeMessageDto $dto): void
    {
        $task->message_updated_at = Carbon::now();
        $task->message = $dto->message;
        $task->save();
    }

    /**
     */
    public function changeResponsible(Task $task, ChangeResponsibleDto $dto): void
    {
        $chain = $task->user_chain;
        $chain[] = $dto->responsibleUser->id;

        if ($task->responsibleUser->isCurator()) {
            $task->responsible_curator_id = $task->responsible_id;
        }
        $task->responsible_id = $dto->responsibleUser->id;
        $task->user_chain = $chain;

        if ($task->estimate_in_minutes) {
            $task->responsible_date = now();
        }

        $task->save();
    }

    /**
     */
    public function changeEstimate(Task $task, ChangeEstimateDto $dto): void
    {
        $task->estimate_in_minutes = $dto->estimateInMinutes;
        if (!$task->responsible_date) {
            $task->responsible_date = now();
        }
        $task->save();
    }

    public function changeHasError(Task $task, ChangeHasErrorDto $dto): void
    {
        $task->has_error = $dto->hasError;
        $task->save();
    }

    public function changeIsUrgency(Task $task, ChangeIsUrgencyDto $dto): void
    {
        $task->is_urgency = $dto->isUrgency;
        $task->save();
    }

    public function changeType(Task $task, ChangeTypeDto $dto): void
    {
        $task->type_id = $dto->typeId;
        $task->save();
    }

    public function setResponsible(Task $task, string $userId): void
    {
        $task->responsible_id = $userId;
        if ($task->estimate_in_minutes) {
            $task->responsible_date = now();
        }
        $task->save();
    }

    public function getHistory(Task $task): Collection
    {
        return $task->comments()->with(['user', 'files'])->get()
            ->merge($task->logs()->with('user')->get())
            ->sortBy('created_at');
    }

    /**
     * @param string $responsibleId
     *
     * @return mixed
     */
    public function getExecutingTaskByResponsible(string $responsibleId): mixed
    {
        return Task::where('responsible_id', $responsibleId)
            ->where('status', TaskStatus::EXECUTING)
            ->first();
    }

    /**
     * @param string $responsibleId
     *
     * @return mixed
     */
    public function getLunchTaskByResponsible(string $responsibleId): mixed
    {
        return Task::where('responsible_id', $responsibleId)
            ->where('status', TaskStatus::LUNCH->value)
            ->first();
    }

    /**
     * @param string $responsibleId
     *
     * @return mixed
     */
    public function getCheckTaskByResponsible(string $responsibleId): mixed
    {
        return Task::where('responsible_id', $responsibleId)
            ->where('status', TaskStatus::CHECK->value)
            ->first();
    }

    /**
     * @param string $responsibleId
     *
     * @return mixed
     */
    public function getVerifiedTaskByResponsible(string $responsibleId): mixed
    {
        return Task::where('responsible_id', $responsibleId)
            ->where('status', TaskStatus::VERIFIED->value)
            ->first();
    }

    public function deleteById(string $id): bool
    {
        TaskLog::where('task_id', $id)->delete();
        TaskStatusLog::where('task_id', $id)->delete();
        TaskTime::where('task_id', $id)->delete();
        return parent::deleteById($id);
    }
}
