<?php

namespace App\Modules\Crm\Modules\Deal\Repository;

use App\Models\User;
use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
use App\Modules\Crm\Models\CrmDealCommission;
use App\Modules\Crm\Modules\Base\Repository\AbstractRepository;
use App\Modules\Crm\Modules\Deal\Dto\ChangeStateDto;
use App\Modules\Crm\Modules\Deal\Dto\CreateDealDto;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Service\EstimateParser;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DealRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDeal::class;
    }

    public function performDeleteById(mixed $id): void
    {
        CrmDealCommission::where('deal_id', $id)->delete();
        CrmDealAccountingDocument::where('crm_deal_id', $id)->delete();
        $this->getQuery()->where('id', $id)->delete();
    }

    public function create(CreateDealDto $dto): CrmDeal
    {
        /** @var CrmDeal $model */
        $model = $this->performCreate($dto);

        return $model;
    }

    /**
     * Список годов, за которые были созданы сделки
     *
     * @return Collection
     */
    public function getGroupByYear(): Collection
    {
        return collect(DB::select("SELECT TO_CHAR(crm_deals.created_at, 'YYYY') as year FROM crm_deals GROUP BY TO_CHAR(crm_deals.created_at, 'YYYY')"));
    }

    /**
     * @param string   $status
     * @param array    $filter
     * @param int|null $limit
     *
     * @return CursorPaginator
     */
    public function getAllWithRelationsByStatus(
        string $status,
        array $filter = [],
        int|null $limit = 10
    ): CursorPaginator
    {
        $builder = $this->getAllWithRelationsBuilder()
            ->select('crm_deals.*')
            ->where('crm_deals.state', $status);
        $this->access($builder, $filter);
        $this->filter($builder, $filter);
        return $builder->cursorPaginate($limit);
    }

    /**
     * @param string $boardId
     * @param array  $filter
     *
     * @return CrmDeal
     */
    public function getStat(
        string $boardId,
        array $filter = []
    ): CrmDeal
    {
        $builder = $this->getQuery()
            ->selectRaw('COUNT(*), SUM(crm_deals.preliminary_budget)')
            ->join('crm_boards', 'crm_boards.id', '=', 'crm_deals.board_id')
            ->where('crm_deals.board_id', $boardId);
        $this->access($builder, $filter);
        $this->filter($builder, $filter);
        return $builder->get()[0];
    }

    /**
     * @param string $boardId
     * @param array  $filter
     *
     * @return Collection
     */
    public function getStatByStatus(
        string $boardId,
        array $filter = []
    ): Collection
    {
        $builder = $this->getQuery()
            ->selectRaw('crm_deals.state, COUNT(*), SUM(crm_deals.preliminary_budget)')
            ->join('crm_boards', 'crm_boards.id', '=', 'crm_deals.board_id')
            ->where('crm_deals.board_id', $boardId)
            ->groupBy('crm_deals.state');
        $this->access($builder, $filter);
        $this->filter($builder, $filter);
        return $builder->get();
    }

    private function getAllWithRelationsBuilder(): Builder
    {
        return $this->getQuery()
            ->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks']);
    }

    /**
     * @param array    $filter
     * @param int|null $page
     * @param int|null $limit
     *
     * @return LengthAwarePaginator
     */
    public function paginateAllWithRelations(array $filter = [], ?int $page = null, ?int $limit = null): LengthAwarePaginator
    {
        $builder = $this->getAllWithRelationsBuilder();
        $this->access($builder, $filter);
        $this->filter($builder, $filter);
        return $builder->paginate($limit ?? 10, ['*'], 'page', $page ?? 1);
    }

    /**
     * @param array $filter
     *
     * @return float
     */
    public function getDealsPreliminaryBudget(array $filter = []): float
    {
        $builder = $this->getAllWithRelationsBuilder();
        $this->access($builder, $filter);
        $this->filter($builder, $filter);
        $result = $builder->selectRaw('SUM(preliminary_budget) as preliminary_budget')->get();
        return $result[0]->preliminary_budget ?? 0;
    }

    /**
     * @param CrmDeal $deal
     *
     * @return Collection
     */
    public function getRelated(CrmDeal $deal): Collection
    {
        $builder = $this->getQuery()->with(['company', 'responsibleUser', 'commission', 'tasks']);
        $builder = $builder->whereHas('company', function (Builder $query) use ($deal) {
            $query->where('id', $deal->company_id);
        });
        $builder->whereNot('id', $deal->id);
        return $builder->get();
    }

    /**
     * @param string $agentId
     *
     * @return Collection
     */
    public function getByAgent(string $agentId): Collection
    {
        $builder = $this->getQuery()->with(['company', 'responsibleUser', 'commission', 'tasks']);
        $builder = $builder->whereHas('dealAgents', function (Builder $query) use ($agentId) {
            $query->where('agent_id', $agentId);
        });
        return $builder->get();
    }

    /**
     * @param string $companyId
     *
     * @return Collection
     */
    public function getByCompany(string $companyId): Collection
    {
        $builder = $this->getQuery()->with(['company', 'responsibleUser', 'commission', 'tasks']);
        $builder->where('company_id', $companyId);
        return $builder->get();
    }

    /**
     * @param string $agentId
     *
     * @return Collection
     */
    public function getPaidByAgent(string $agentId): Collection
    {
        $builder = $this->getQuery()->with(['company', 'responsibleUser', 'commission', 'tasks']);
        $builder = $builder->whereHas('dealAgents', function (Builder $query) use ($agentId) {
            $query->where('agent_id', $agentId);
        });
        $builder->where('state', ActiveClientState::PAID->value);
        return $builder->get();
    }

    public function changeState(ChangeStateDto $dto): void
    {
        $this->performUpdateById($dto);
    }

    public function getHistory(CrmDeal $deal): Collection
    {
        $events = $deal->events
            ->merge($deal->commission->events ?? new Collection())
            ->merge($deal->company->events ?? new Collection())
            ->merge($deal->company->entity->events ?? new Collection())
            ->merge($deal->comments()->with(['user', 'files'])->get() ?? new Collection());

        $tasks = $deal->tasks()->with(['responsibleUser', 'type'])->get();

        $tasksComments = new Collection();
        /** @var Task $task */
        foreach ($tasks as $task) {
            $tasksComments = $tasksComments->merge($task->logs()->with(['task', 'user'])->get());
        }
        $events = $events->merge($tasksComments);

        // Заявки и статусы заявок
        foreach ($deal->bids as $bid) {
            $events = $events->merge($bid->events);
            foreach ($bid->statuses as $status) {
                $events = $events->merge($status->events);
            }
        }

        return $events->sortBy('created_at');
    }

    /**
     * Статистика по сделке
     *
     * @param CrmDeal $deal
     *
     * @return array
     */
    public function getStatistics(CrmDeal $deal): array
    {
        $timeSpentInSecondsResult = DB::select("SELECT
                task_times.counted AS counted,
                task_times.time_spent AS time_spent
                FROM tasks
                LEFT JOIN task_times ON task_times.task_id = tasks.id
                WHERE taskable_type = ? AND taskable_id = ?", [CrmDeal::class, $deal->id]);
        return [
            'dayInWork' => $deal->created_at->diffInDays(($deal->paid_for ? $deal->paid_for : Carbon::now())),
            'numberOfNotes' => $deal->comments()->count(),
            'timeSpent' => (new EstimateParser())->toString((float)($timeSpentInSecondsResult[0]->time_spent ?? 0)),
            'countedTimeSpent' => (new EstimateParser())->toString((float)($timeSpentInSecondsResult[0]->counted ?? 0))
        ];
    }

    /**
     * @param Builder $builder
     * @param array   $filter
     *
     * @return void
     */
    private function access(Builder $builder, array $filter = []): void
    {
        /** @var User $user */
        $user = User::find($filter['userId'] ?? null);
        if ($user->hasPermissionTo('deal.limit.my')) {
            $builder->where('responsible_user_id', $user->id);
        }
        if ($user->hasPermissionTo('deal.limit.department')) {
            $builder->whereIn('responsible_user_id', $user->department->users->pluck('id'));
        }
        if ($user->hasPermissionTo('deal.limit.task')) {
            $builder->whereHas('tasks', function (Builder $query) use ($user) {
                $query->where('responsible_id', $user->id);
            });
        }
    }

    /**
     * @param Builder $builder
     * @param array   $filter
     *
     * @return void
     */
    private function filter(Builder $builder, array $filter = []): void
    {
        if (empty($filter)) {
            return;
        }
        if (!empty($filter['board'] ?? null)) {
            $builder->where('board_id', $filter['board']);
        }
        if (!empty($filter['search'] ?? null)) {
            $builder->where(function (Builder $query) use ($filter) {
                $query->whereHas('company.entity', function (Builder $query) use ($filter) {
                    $query->where('full_name', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('short_name', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('inn', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('kpp', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('ogrn', 'ilike', "%{$filter['search']}%");
                });
                $query->orWhere('crm_deals.title', 'ilike', "%{$filter['search']}%");
                $query->orWhereRaw('crm_deals.id::text = ?', $filter['search']);
                $query->orWhereRaw('crm_deals.company_id::text = ?', $filter['search']);
            });
        }
        if (!empty($filter['createdAt']['from'] ?? null)) {
            $builder->whereDate('crm_deals.created_at', '>=', $filter['createdAt']['from']);
        }
        if (!empty($filter['createdAt']['to'] ?? null)) {
            $builder->whereDate('crm_deals.created_at', '<=', $filter['createdAt']['to']);
        }
        if (!empty($filter['states'])) {
            $builder->whereIn('crm_deals.state', $filter['states']);
        }
        if (!empty($filter['states_not'])) {
            $builder->whereNotIn('crm_deals.state', $filter['states_not']);
        }
        if (($filter['managers']['type'] === 'my')) {
            $builder->where('responsible_user_id', auth()->user()->id ?? null);
        }
        if (($filter['managers']['type'] === 'list') && !empty($filter['managers']['selected'] ?? [])) {
            $builder->whereIn('crm_deals.manager_user_id', $filter['managers']['selected']);
        }
        if (!empty($filter['departments'])) {
            $builder->whereIn('crm_deals.department_id', $filter['departments']);
        }
        if (!empty($filter['paid_for']['from'] ?? null)) {
            $builder->whereDate('crm_deals.paid_for', '>=', $filter['paid_for']['from']);
        }
        if (!empty($filter['paid_for']['to'] ?? null)) {
            $builder->whereDate('crm_deals.paid_for', '<=', $filter['paid_for']['to']);
        }
        if (!empty($filter['client_types'])) {
            $builder->whereIn('crm_deals.client_type', $filter['client_types']);
        }
        if (!empty($filter['product_types'])) {
            $builder->whereIn('crm_deals.product_type', $filter['product_types']);
        }
        if (!empty($filter['source_types'])) {
            $builder->whereIn('crm_deals.source_type', $filter['source_types']);
        }
        if (!empty($filter['source_channels'])) {
            $builder->whereIn('crm_deals.source_channel', $filter['source_channels']);
        }
        if (!empty($filter['sum_from'])) {
            $builder->whereRaw('(crm_deals.exec_sum::float + crm_deals.credit_sum::float) > ?', [$filter['sum_from']]);
        }
        if (!empty($filter['sum_to'])) {
            $builder->whereRaw('(crm_deals.exec_sum::float + crm_deals.credit_sum::float) <= ?', [$filter['sum_to']]);
        }
        if (!empty($filter['title'])) {
            $builder->where('crm_deals.title', 'ilike', "%{$filter['title']}%");
        }
        if (!empty($filter['responsible'])) {
            $builder->whereHas('responsibleUser', function (Builder $query) use ($filter) {
                $query->where('fio', 'ilike', "%{$filter['responsible']}%");
                $query->orWhere('email', 'ilike', "%{$filter['responsible']}%");
            });
        }
        if (!empty($filter['inn'])) {
            $builder->whereHas('company.entity', function (Builder $query) use ($filter) {
                $query->where('inn', $filter['inn']);
            });
        }
        if (!empty($filter['ogrn'])) {
            $builder->whereHas('company.entity', function (Builder $query) use ($filter) {
                $query->where('ogrn', $filter['ogrn']);
            });
        }
        if (!empty($filter['company_name'])) {
            $builder->whereHas('company.entity', function (Builder $query) use ($filter) {
                $query->where('full_name', 'ilike', "%{$filter['company_name']}%");
                $query->orWhere('short_name', 'ilike', "%{$filter['company_name']}%");
            });
        }

        // Фильтр по комиссии
        if ($this->hasCommissionCondition($filter)) {
            $builder->whereHas('commission', function (Builder $query) use ($filter) {
                if (!empty($filter['is_budget_paid_for'] ?? [])) {
                    $query->whereNotNull('budget_paid_for');
                }
                if (!empty($filter['budget_company_from'] ?? null)) {
                    $query->where('budget_company', '>', $filter['budget_company_from']);
                }
                if (!empty($filter['budget_company_to'] ?? null)) {
                    $query->where('budget_company', '<=', $filter['budget_company_from']);
                }
            });
        }

        // Фильтр по задачам
        if ($this->hasTaskCondition($filter)) {
            $builder->whereHas('tasks', function (Builder $query) use ($filter) {
                if (!empty($filter['task_closed_at']['from'] ?? null)) {
                    $query->whereDate('finish_date', '>=', $filter['task_closed_at']['from']);
                }
                if (!empty($filter['task_closed_at']['to'] ?? null)) {
                    $query->whereDate('finish_date', '<=', $filter['task_closed_at']['to']);
                }
                if (!empty($filter['task_created_at']['from'] ?? null)) {
                    $query->whereDate('created_at', '>=', $filter['task_created_at']['from']);
                }
                if (!empty($filter['task_created_at']['to'] ?? null)) {
                    $query->whereDate('created_at', '<=', $filter['task_created_at']['to']);
                }
                if (!empty($filter['task_author'] ?? [])) {
                    $query->whereIn('author_id', $filter['task_author']);
                }
                if (!empty($filter['task_responsible'] ?? [])) {
                    $query->whereIn('responsible_id', $filter['task_responsible']);
                }
                if (!empty($filter['task_curator'] ?? [])) {
                    $query->whereIn('responsible_curator_id', $filter['task_curator']);
                }
                if (!empty($filter['task_statuses'] ?? [])) {
                    $query->whereIn('status', $filter['task_statuses']);
                }
            });
        }
    }

    /**
     * @param array $filter
     *
     * @return bool
     */
    private function hasCommissionCondition(array $filter = []): bool
    {
        return !empty($filter['is_budget_paid_for'] ?? [])
            || !empty($filter['budget_company_from'] ?? null)
            || !empty($filter['budget_company_to'] ?? null);
    }

    /**
     * @param array $filter
     *
     * @return bool
     */
    private function hasTaskCondition(array $filter = []): bool
    {
        return !empty($filter['task_closed_at']['from'] ?? null)
            || !empty($filter['task_closed_at']['to'] ?? null)
            || !empty($filter['task_created_at']['from'] ?? null)
            || !empty($filter['task_created_at']['to'] ?? null)
            || !empty($filter['task_author'] ?? [])
            || !empty($filter['task_responsible'] ?? [])
            || !empty($filter['task_curator'] ?? [])
            || !empty($filter['task_statuses'] ?? []);
    }
}
