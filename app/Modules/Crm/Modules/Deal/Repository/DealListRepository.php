<?php

namespace App\Modules\Crm\Modules\Deal\Repository;

use App\Enums\Criteria\UserCriteriaTypeEnum;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaCursorDto;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaPaginatorDto;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\Filter;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DealListRepository extends BaseAbstract
{
    public function __construct(CrmDeal $deal)
    {
        parent::__construct($deal);
    }

    /**
     * @param CriteriaPaginatorDto $criteria
     *
     * @return LengthAwarePaginator
     */
    public function allByCriteria(CriteriaPaginatorDto $criteria): LengthAwarePaginator
    {
        $builder = $this->getQuery()->select('crm_deals.*')
            ->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks', 'state']);
        $this->access($builder, $criteria->userId);
        $this->filter($builder, $criteria->filter);
        $this->sort($builder);
        return $builder->paginate($criteria->limit ?: PHP_INT_MAX, $criteria->page);
    }

    /**
     * @param CriteriaCursorDto $criteria
     * @param string            $stateId
     *
     * @return CursorPaginator
     */
    public function allByCriteriaAndStateCursor(CriteriaCursorDto $criteria, string $stateId): CursorPaginator
    {
        $builder = $this->getQuery()->select('crm_deals.*')
            ->where('crm_deals.state_id', $stateId)
            ->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks', 'state']);
        $this->access($builder, $criteria->userId);
        $this->filter($builder, $criteria->filter);
        return $builder->cursorPaginate($criteria->limit ?: PHP_INT_MAX);
    }

    /**
     * Сумма по полю "планируемый бюджет"
     *
     * @param CriteriaPaginatorDto|CriteriaCursorDto $criteria
     * @param string|null                            $stateId
     *
     * @return float
     */
    public function preliminaryBudgetSum(CriteriaPaginatorDto|CriteriaCursorDto $criteria, ?string $stateId = null): float
    {
        $builder = $this->getQuery()->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks', 'state']);
        if (!empty($state)) {
            $builder->where('crm_deals.state_id', $stateId);
        }
        $this->access($builder, $criteria->userId);
        $this->filter($builder, $criteria->filter);
        $result = $builder->selectRaw('SUM(preliminary_budget) as preliminary_budget')->get();
        return $result[0]->preliminary_budget ?? 0;
    }

    /**
     * Сумма по полю "Бюджет на компанию"
     *
     * @param CriteriaPaginatorDto|CriteriaCursorDto $criteria
     * @param string|null                            $stateId
     *
     * @return float
     */
    public function budgetCompanySum(CriteriaPaginatorDto|CriteriaCursorDto $criteria, ?string $stateId = null): float
    {
        $builder = $this->getQuery()->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks', 'state']);
        if (!empty($state)) {
            $builder->where('crm_deals.state_id', $stateId);
        }
        $builder->join('crm_deal_commissions','crm_deal_commissions.deal_id', '=', 'crm_deals.id');
        $this->access($builder, $criteria->userId);
        $this->filter($builder, $criteria->filter);
        $result = $builder->selectRaw('SUM(crm_deal_commissions.budget_company) as budget_company')->get();
        return $result[0]->budget_company ?? 0;
    }

    /**
     * @param CriteriaPaginatorDto|CriteriaCursorDto $criteria
     * @param string|null                            $stateId
     *
     * @return float
     */
    public function count(CriteriaPaginatorDto|CriteriaCursorDto $criteria, ?string $stateId = null): float
    {
        $builder = $this->getQuery()->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks', 'state']);
        if (!empty($state)) {
            $builder->where('crm_deals.state_id', $stateId);
        }
        $this->access($builder, $criteria->userId);
        $this->filter($builder, $criteria->filter);
        $result = $builder->selectRaw('COUNT(*) as count')->get();
        return $result[0]->count ?? 0;
    }

    /**
     * @param Builder $builder
     * @param string  $userId
     *
     * @return void
     */
    private function access(Builder $builder, string $userId): void
    {
        /** @var User $user */
        $user = User::find($userId);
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

    private function filter(Builder $builder, Filter $filter): void
    {
        // Строка поиска
        if ($filter->search ?? null) {
            $builder->where(function (Builder $query) use ($filter) {
                $query->whereHas('company.entity', function (Builder $query) use ($filter) {
                    $query->where('full_name', 'ilike', "%{$filter->search}%");
                    $query->orWhere('short_name', 'ilike', "%{$filter->search}%");
                    $query->orWhere('inn', 'ilike', "%{$filter->search}%");
                    $query->orWhere('kpp', 'ilike', "%{$filter->search}%");
                    $query->orWhere('ogrn', 'ilike', "%{$filter->search}%");
                });
                $query->orWhere('crm_deals.title', 'ilike', "%{$filter->search}%");
                $query->orWhereRaw('crm_deals.id::text = ?', $filter->search);
                $query->orWhereRaw('crm_deals.company_id::text = ?', $filter->search);
            });
        }
        // Менеджер по сделке
        if ($filter->managers && $filter->managers->type !== UserCriteriaTypeEnum::ALL) {
            $builder->whereIn('crm_deals.manager_user_id', $filter->managers->selected);
        }
        // Дата создания
        if ($filter->createdAt && $filter->createdAt->hasFrom()) {
            $builder->whereDate('crm_deals.created_at', '>=', $filter->createdAt->from);
        }
        if ($filter->createdAt && $filter->createdAt->hasTo()) {
            $builder->whereDate('crm_deals.created_at', '<=', $filter->createdAt->to);
        }
        // Наименование сделки
        if (!empty($filter->title)) {
            $builder->where('crm_deals.title', 'ilike', "%{$filter->title}%");
        }
        // Доска
        if (!empty($filter->board)) {
            $builder->where('crm_deals.board_id', $filter->board);
        }
        // Отдел
        if (!empty($filter->departments)) {
            $builder->whereIn('crm_deals.department_id', $filter->departments);
        }
        // Тип клиента
        if (!empty($filter->clientTypes)) {
            $builder->whereIn('crm_deals.client_type', $filter->clientTypes);
        }
        // Продукт
        if (!empty($filter->productTypes)) {
            $builder->whereIn('crm_deals.product_type', $filter->productTypes);
        }
        // Источник
        if (!empty($filter->sourceTypes)) {
            $builder->whereIn('crm_deals.source_type', $filter->sourceTypes);
        }
        // Канал источника
        if (!empty($filter->sourceChannels)) {
            $builder->whereIn('crm_deals.source_channel', $filter->sourceChannels);
        }
        // Сумма (сумма БГ + сумма кредита)
        if ($filter->sum && $filter->sum->hasFrom()) {
            $builder->whereRaw('(crm_deals.exec_sum::float + crm_deals.credit_sum::float) > ?', [$filter->sum->from]);
        }
        if ($filter->sum && $filter->sum->hasTo()) {
            $builder->whereRaw('(crm_deals.exec_sum::float + crm_deals.credit_sum::float) <= ?', [$filter->sum->to]);
        }
        // Дата оплаты
        if ($filter->paidFor && $filter->paidFor->hasFrom()) {
            $builder->whereDate('crm_deals.paid_for', '>=', $filter->paidFor->from);
        }
        if ($filter->paidFor && $filter->paidFor->hasTo()) {
            $builder->whereDate('crm_deals.paid_for', '<=', $filter->paidFor->to);
        }
        // Фильтр по статусам
        if ($filter->hasStateCriteria()) {
            $builder->whereHas('state', function (Builder $query) use ($filter) {
                if (!empty($filter->states)) {
                    $query->whereIn('name', $filter->states);
                }
                if (!empty($filter->statesNot)) {
                    $query->whereNotIn('name', $filter->statesNot);
                }
            });
        }
        // Фильтр по компании
        if ($filter->hasCompanyCriteria()) {
            $builder->whereHas('company.entity', function (Builder $query) use ($filter) {
                if (!empty($filter->companyInn)) {
                    $query->where('inn', $filter->companyInn);
                }
                if (!empty($filter->companyOgrn)) {
                    $query->where('ogrn', $filter->companyOgrn);
                }
                if (!empty($filter->companyName)) {
                    $query->where('full_name', 'ilike', "%{$filter->companyName}%");
                    $query->orWhere('short_name', 'ilike', "%{$filter->companyName}%");
                }
            });
        }
        // Фильтр по комиссии
        if ($filter->hasCommissionCriteria()) {
            $builder->whereHas('commission', function (Builder $query) use ($filter) {
                // Оплачен ли ананас
                if (count($filter->isBudgetPaidFor ?? []) === 1) {
                    if (in_array(true, $filter->isBudgetPaidFor ?? [])) {
                        $query->whereNotNull('budget_paid_for');
                    } elseif (in_array(false, $filter->isBudgetPaidFor ?? [])) {
                        $query->whereNull('budget_paid_for');
                    }
                }
                // Дата оплаты ананаса
                if ($filter->budgetPaidFor && $filter->budgetPaidFor->hasFrom()) {
                    $query->whereDate('budget_paid_for', '>=', $filter->budgetPaidFor->from);
                }
                if ($filter->budgetPaidFor && $filter->budgetPaidFor->hasTo()) {
                    $query->whereDate('budget_paid_for', '<=', $filter->budgetPaidFor->to);
                }
                // Бюджет компании
                if ($filter->budgetCompany && $filter->budgetCompany->hasFrom()) {
                    $query->where('budget_company', '>=', $filter->budgetCompany->from);
                }
                if ($filter->budgetCompany && $filter->budgetCompany->hasTo()) {
                    $query->where('budget_company', '<=', $filter->budgetCompany->to);
                }
            });
        }
        // Фильтр по задачам
        if ($filter->hasTasksCriteria()) {
            $builder->whereHas('tasks', function (Builder $query) use ($filter) {
                if ($filter->tasksClosedAt && $filter->tasksClosedAt->hasFrom()) {
                    $query->whereDate('finish_date', '>=', $filter->tasksClosedAt->from);
                }
                if ($filter->tasksClosedAt && $filter->tasksClosedAt->hasTo()) {
                    $query->whereDate('finish_date', '<=', $filter->tasksClosedAt->to);
                }
                if ($filter->tasksCreatedAt && $filter->tasksCreatedAt->hasFrom()) {
                    $query->whereDate('created_at', '>=', $filter->tasksCreatedAt->from);
                }
                if ($filter->tasksCreatedAt && $filter->tasksCreatedAt->hasTo()) {
                    $query->whereDate('created_at', '<=', $filter->tasksCreatedAt->to);
                }
                if (!empty($filter->tasksAuthor)) {
                    $query->whereIn('author_id', $filter->tasksAuthor);
                }
                if (!empty($filter->tasksResponsible)) {
                    $query->whereIn('responsible_id', $filter->tasksResponsible);
                }
                if (!empty($filter->tasksCurator)) {
                    $query->whereIn('responsible_curator_id', $filter->tasksCurator);
                }
                if (!empty($filter->tasksStatuses)) {
                    $query->whereIn('status', $filter->tasksStatuses);
                }
            });
        }
        // Фильтр агентам
        if ($filter->hasAgentsCriteria()) {
            $builder->whereHas('dealAgents.agent', function (Builder $query) use ($filter) {
                if (!empty($filter->agentsPlatformTypes)) {
                    $query->whereIn('platform', $filter->agentsPlatformTypes);
                }
            });
        }
    }

    private function sort(Builder $builder): void
    {
        $builder->join('crm_states', 'crm_deals.state_id', '=', 'crm_states.id')
            ->orderBy('crm_states.priority')->orderByDesc('crm_deals.created_at');
    }
}
