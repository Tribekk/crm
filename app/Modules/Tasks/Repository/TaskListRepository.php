<?php

namespace App\Modules\Tasks\Repository;

use App\Models\User;
use App\Modules\Tasks\Dto\Request\List\CriteriaDto;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Repository\RawAbstract;
use Illuminate\Contracts\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HigherOrderWhenProxy;

class TaskListRepository extends RawAbstract
{
    /**
     * Все задачи с учетом фильтрации
     * Курсорная пагинация
     *
     * @param string      $status
     * @param CriteriaDto $criteria
     * @param int|null    $limit
     *
     * @return CursorPaginator
     */
    public function allByCriteriaCursor(
        string      $status,
        CriteriaDto $criteria,
        int|null    $limit = 10
    ): CursorPaginator
    {
        $builder = Task::query()
            ->with(['deal', 'responsibleUser', 'author', 'deal.company.entity', 'type'])
            ->select('tasks.*')
            ->where('tasks.status', $status);
        $this->filter($builder, $criteria);
        return $builder->cursorPaginate($limit);
    }

    /**
     * @param CriteriaDto $criteria
     *
     * @return Collection
     */
    public function getStatByStatus(CriteriaDto $criteria): Collection
    {
        $builder = Task::query()
            ->selectRaw('tasks.status, COUNT(*)')
            ->with(['deal', 'responsibleUser', 'author', 'deal.company.entity', 'type']);
        $this->filter($builder, $criteria);
        return $builder->groupBy('tasks.status')->get();
    }
    /**
     * Сумма по полю "планируемый бюджет"
     *
     * @param CriteriaDto $criteria
     *
     * @return int
     */
    public function estimateInMinutesSum(CriteriaDto $criteria): int
    {
        $builder = Task::query()
            ->selectRaw('SUM(estimate_in_minutes) as estimate_in_minutes')
            ->with(['deal', 'responsibleUser', 'author', 'deal.company.entity', 'type']);
        $this->filter($builder, $criteria);
        $result = $builder->get();
        return $result[0]->estimate_in_minutes ?? 0;
    }

    /**
     * @param EloquentBuilder     $query
     * @param CriteriaDto $criteria
     *
     * @return void
     */
    private function filter(EloquentBuilder $query, CriteriaDto $criteria): void
    {
        $query
            ->when(($criteria->filter->createdAt->from ?? false), function (EloquentBuilder $builder) use ($criteria) {
                $builder->whereDate('tasks.created_at', '>=', $criteria->filter->createdAt->from);
            })
            ->when(($criteria->filter->createdAt->to ?? false), function (EloquentBuilder $builder) use ($criteria) {
                $builder->whereDate('tasks.created_at', '<=', $criteria->filter->createdAt->to);
            })
            ->when($criteria->filter->search, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where(function (EloquentBuilder $query) use ($criteria) {
                    $query->where('tasks.title', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('tasks.message', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhereHas('deal', function (EloquentBuilder $query) use ($criteria) {
                        $query->where('title', 'ilike', "%{$criteria->filter->search}%");
                    });
                    $query->orWhereHas('deal.company.entity', function (EloquentBuilder $query) use ($criteria) {
                        $query->where('short_name', 'ilike', "%{$criteria->filter->search}%");
                        $query->orWhere('full_name', 'ilike', "%{$criteria->filter->search}%");
                        $query->orWhere('inn', '=', $criteria->filter->search);
                        $query->orWhere('ogrn', '=', $criteria->filter->search);
                    });
                });
            })
            ->when($criteria->filter->isActive ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->whereNotIn('tasks.status', [TaskStatus::FINISHED, TaskStatus::NOT_RELEVANT]);
            })
            ->when($criteria->filter->isCheck ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.status', TaskStatus::CHECK)
                    ->where('tasks.responsible_curator_id', $criteria->userId);
            })
            ->when($criteria->filter->isClosed ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.status', TaskStatus::FINISHED);
            })
            ->when(($criteria->filter->responsibleId ?? null), function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.responsible_id', $criteria->filter->responsibleId);
            })
            ->when($criteria->filter->authorId, function (EloquentBuilder $builder) use ($criteria) {
                $builder->whereHas('author', function (EloquentBuilder $query) use ($criteria) {
                    $query->where('id', $criteria->filter->authorId);
                });
            })
            ->when($criteria->filter->closed24 ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.status', TaskStatus::FINISHED);
                $builder->whereRaw('((EXTRACT(EPOCH FROM (tasks.finish_date - tasks.responsible_date)) / (60 * 60))) < 24');
            })
            ->when($criteria->filter->hasEstimate ?? false, function (EloquentBuilder $builder) {
                $builder->whereNotNull('tasks.estimate_in_minutes');
            })
            ->when($criteria->filter->hasPlannedFinishDate ?? false, function (EloquentBuilder $builder) {
                $builder->whereNotNull('tasks.planned_finish_date');
            })
            ->when($criteria->filter->hasError ?? false, function (EloquentBuilder $builder) {
                $builder->where('tasks.has_error', true);
            })
            ->when(!empty($criteria->filter->statuses ?? []), function (EloquentBuilder $builder) use ($criteria) {
                $builder->whereIn('tasks.status', $criteria->filter->statuses);
            })
            ->when($criteria->filter->plannedDate->from ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.planned_date', '>=', $criteria->filter->plannedDate->from . ' 00:00:00');
            })
            ->when($criteria->filter->plannedDate->to ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.planned_date', '<=', $criteria->filter->plannedDate->to . ' 23:59:59');
            })
            ->when($criteria->filter->finishDate->from ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.finish_date', '>=', $criteria->filter->finishDate->from . ' 00:00:00');
            })
            ->when($criteria->filter->finishDate->to ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.finish_date', '<=', $criteria->filter->finishDate->to . ' 23:59:59');
            })
            ->when($criteria->filter->startDate->from ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.start_date', '>=', $criteria->filter->startDate->from . ' 00:00:00');
            })
            ->when($criteria->filter->startDate->to ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where('tasks.start_date', '<=', $criteria->filter->startDate->to . ' 23:59:59');
            })
            ->when(!empty($criteria->filter->responsible ?? []), function (EloquentBuilder $builder) use ($criteria) {
                $builder->whereIn('tasks.responsible_id', $criteria->filter->responsible);
            })
            ->when(!empty($criteria->filter->author ?? []), function (EloquentBuilder $builder) use ($criteria) {
                $builder->whereIn('tasks.author_id', $criteria->filter->author);
            })
            ->when(!empty($criteria->filter->curator ?? []), function (EloquentBuilder $builder) use ($criteria) {
                $builder->whereIn('tasks.responsible_curator_id', $criteria->filter->curator);
            })
            ->when($criteria->filter->text ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->where(function (EloquentBuilder $query) use ($criteria) {
                    $query->whereRaw("tasks.title ilike ?", ['%' . $criteria->filter->text . '%']);
                    $query->orWhereRaw("tasks.message ilike ?", ['%' . $criteria->filter->text . '%']);
                });
            })
            ->when($criteria->filter->type ?? false, function (EloquentBuilder $builder) use ($criteria) {
                $builder->whereHas('type', function (EloquentBuilder $query) use ($criteria) {
                    $query->where('id', $criteria->filter->type);
                });
            });
    }

    /**
     * Все задачи с учетом фильтрации
     * Обычная пагинация
     *
     * @param CriteriaDto $criteria
     *
     * @return LengthAwarePaginator
     */
    public function allByCriteriaPaginator(
        CriteriaDto $criteria
    ): LengthAwarePaginator
    {
        $builder = $this->allByCriteria($criteria);
        if ($criteria->filter->isClosed) {
            $builder->orderByRaw("CASE WHEN finish_date IS NULL THEN 0 ELSE 1 END DESC")->orderByDesc('finish_date');
        } else {
            $builder->orderBy('tasks.created_at');
        }
        return $builder->paginate($criteria->limit ?: PHP_INT_MAX, $criteria->page);
    }

    /**
     * Все задачи с учетом фильтрации
     *
     * @param CriteriaDto $criteria
     *
     * @return Builder
     */
    public function allByCriteria(CriteriaDto $criteria): Builder
    {
        return $this->allBuilder()->when(($criteria->filter->createdAt->from ?? false), function (Builder $builder) use ($criteria) {
            $builder->where('tasks.created_at', '>=', $criteria->filter->createdAt->from . ' 00:00:00');
        })
            ->when(($criteria->filter->createdAt->to ?? false), function (Builder $builder) use ($criteria) {
                $builder->where('tasks.created_at', '<=', $criteria->filter->createdAt->to . ' 23:59:59');
            })
            ->when($criteria->filter->search, function (Builder $builder) use ($criteria) {
                $builder->where(function (\Illuminate\Contracts\Database\Query\Builder $query) use ($criteria) {
                    $query->where('tasks.title', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('tasks.message', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('deals.title', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('companies.short_name', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('companies.full_name', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('companies.inn', '=', $criteria->filter->search);
                    $query->orWhere('companies.ogrn', '=', $criteria->filter->search);
                });
            })
            ->when($criteria->filter->isActive ?? false, function (Builder $builder) use ($criteria) {
                $builder->whereNotIn('tasks.status', [TaskStatus::FINISHED, TaskStatus::NOT_RELEVANT]);
            })
            ->when($criteria->filter->isCheck ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('tasks.status', TaskStatus::CHECK)
                    ->where('tasks.responsible_curator_id', $criteria->userId);
            })
            ->when($criteria->filter->isClosed ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('tasks.status', TaskStatus::FINISHED);
            })
            ->when(($criteria->filter->responsibleId ?? null), function (Builder $builder) use ($criteria) {
                $builder->where('tasks.responsible_id', $criteria->filter->responsibleId);
            })
            ->when($criteria->filter->authorId, function (Builder $builder) use ($criteria) {
                $builder->where('authors.id', $criteria->filter->authorId);
            })
            ->when($criteria->filter->closed24 ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('tasks.status', TaskStatus::FINISHED);
                $builder->whereRaw('((EXTRACT(EPOCH FROM (tasks.finish_date - tasks.responsible_date)) / (60 * 60))) < 24');
            })
            ->when($criteria->filter->hasEstimate ?? false, function (Builder $builder) {
                $builder->whereNotNull('tasks.estimate_in_minutes');
            })
            ->when($criteria->filter->hasPlannedFinishDate ?? false, function (Builder $builder) {
                $builder->whereNotNull('tasks.planned_finish_date');
            })
            ->when($criteria->filter->hasError ?? false, function (Builder $builder) {
                $builder->where('tasks.has_error', true);
            })
            ->when(!empty($criteria->filter->statuses ?? []), function (Builder $builder) use ($criteria) {
                $builder->whereIn('tasks.status', $criteria->filter->statuses);
            })
            ->when($criteria->filter->plannedDate->from ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('tasks.planned_date', '>=', $criteria->filter->plannedDate->from . ' 00:00:00');
            })
            ->when($criteria->filter->plannedDate->to ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('tasks.planned_date', '<=', $criteria->filter->plannedDate->to . ' 23:59:59');
            })
            ->when($criteria->filter->finishDate->from ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('tasks.finish_date', '>=', $criteria->filter->finishDate->from . ' 00:00:00');
            })
            ->when($criteria->filter->finishDate->to ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('tasks.finish_date', '<=', $criteria->filter->finishDate->to . ' 23:59:59');
            })
            ->when($criteria->filter->startDate->from ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('tasks.start_date', '>=', $criteria->filter->startDate->from . ' 00:00:00');
            })
            ->when($criteria->filter->startDate->to ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('tasks.start_date', '<=', $criteria->filter->startDate->to . ' 23:59:59');
            })
            ->when(!empty($criteria->filter->responsible ?? []), function (Builder $builder) use ($criteria) {
                $builder->whereIn('tasks.responsible_id', $criteria->filter->responsible);
            })
            ->when(!empty($criteria->filter->author ?? []), function (Builder $builder) use ($criteria) {
                $builder->whereIn('tasks.author_id', $criteria->filter->author);
            })
            ->when(!empty($criteria->filter->curator ?? []), function (Builder $builder) use ($criteria) {
                $builder->whereIn('tasks.responsible_curator_id', $criteria->filter->curator);
            })
            ->when($criteria->filter->text ?? false, function (Builder $builder) use ($criteria) {
                $builder->where(function (Builder $query) use ($criteria) {
                    $query->whereRaw("tasks.title ilike ?", ['%' . $criteria->filter->text . '%']);
                    $query->orWhereRaw("tasks.message ilike ?", ['%' . $criteria->filter->text . '%']);
                });
            })
            ->when($criteria->filter->type ?? false, function (Builder $builder) use ($criteria) {
                $builder->where('task_types.id', $criteria->filter->type);
            });
    }

    private function allBuilder(): Builder
    {
        return $this->getQuery()
            ->selectRaw('
                tasks.id as id,
                tasks.title,
                tasks.message,
                tasks.status,
                tasks.planned_date as "plannedDate",
                tasks.created_at as "createdDate",
                tasks.planned_start_date as "plannedStartDate",
                tasks.start_date as "startDate",
                tasks.planned_finish_date as "plannedFinishDate",
                tasks.finish_date as "finishDate",
                tasks.responsible_date as "responsibleDate",
                tasks.has_error as "hasError",
                tasks.is_urgency as "isUrgency",
                tasks.estimate_in_minutes as "estimateInMinutes",
                responsible_users.fio as "responsibleUser.fio",
                authors.fio as "author.fio",
                curators.fio as "curators.fio",
                task_types.id as "type.id",
                task_types.title as "type.title",
                (
                    SELECT SUM(EXTRACT(EPOCH FROM(
                        (CASE WHEN task_status_logs.finished_at IS NULL THEN now() ELSE task_status_logs.finished_at END)
                        - task_status_logs.started_at
                    ))) FROM task_status_logs WHERE task_status_logs.task_id = tasks.id AND task_status_logs.status = \'EXECUTING\'
                ) AS "timeSpentInSeconds",
                task_times.counted AS "countedTimeSpentInSeconds",
                deals.title as "dealTitle",
                companies.short_name as "companyTitle"
                '
            )
            ->leftJoin('task_times', 'task_times.task_id', '=', 'tasks.id')
            ->leftJoin('crm_deals as deals', 'deals.id', '=', 'tasks.taskable_id')
            ->leftJoin('crm_companies', 'crm_companies.id', '=', 'deals.company_id')
            ->leftJoin('entities as companies', 'companies.id', '=', 'crm_companies.entity_id')
            ->leftJoin('users as responsible_users', 'responsible_users.id', '=', 'tasks.responsible_id')
            ->leftJoin('users as authors', 'authors.id', '=', 'tasks.author_id')
            ->leftJoin('users as curators', 'curators.id', '=', 'tasks.responsible_curator_id')
            ->join('task_types', 'task_types.id', '=', 'tasks.type_id');
    }

    public function nonViewedTaskIdsForUser(string $userId): array
    {
        $list = $this->getQuery()
            ->select(['tasks.id'])
            ->where(function (Builder $query) use ($userId) {
                $query->where('tasks.responsible_id', $userId);
                $query->where('tasks.is_viewed_by_responsible_user', false);
            })
            ->orWhere(function (Builder $query) use ($userId) {
                $query->where('tasks.author_id', $userId);
                $query->where('tasks.is_viewed_by_author', false);
            })
            ->get()
            ->pluck('id')
            ->toArray();

        return array_unique($list);
    }

    /**
     * Количество задач на проверке
     *
     * @param User $user
     *
     * @return int
     */
    public function getCheckTaskCount(User $user): int
    {
        $select = DB::select('SELECT COUNT(*) FROM tasks WHERE tasks.status = :status AND tasks.responsible_curator_id = :id', [
            'status' => TaskStatus::CHECK->value,
            'id' => $user->id
        ]);
        return $select[0]->count ?? 0;
    }

    protected function getTable(): string
    {
        return 'tasks';
    }
}
