<?php

namespace App\Modules\Crm\Modules\Deal\Repository;

use App\Enums\Criteria\UserCriteriaTypeEnum;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaDto;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DealListRepository extends BaseAbstract
{
    public function __construct(CrmDeal $deal)
    {
        parent::__construct($deal);
    }

    /**
     * @param CriteriaDto $criteria
     *
     * @return LengthAwarePaginator
     */
    public function allByCriteria(CriteriaDto $criteria): LengthAwarePaginator
    {
        $builder = $this->getQuery()->select('*')->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks']);
        $this->access($builder, $criteria);
        $this->filter($builder, $criteria);
        return $builder->paginate($criteria->limit ?: PHP_INT_MAX, $criteria->page);
    }

    /**
     * @param CriteriaDto $criteria
     *
     * @return float
     */
    public function preliminaryBudgetSum(CriteriaDto $criteria): float
    {
        $builder = $this->getQuery()->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks']);
        $this->access($builder, $criteria);
        $this->filter($builder, $criteria);
        $result = $builder->selectRaw('SUM(preliminary_budget) as preliminary_budget')->get();
        return $result[0]->preliminary_budget ?? 0;
    }

    /**
     * @param CriteriaDto $criteria
     *
     * @return float
     */
    public function count(CriteriaDto $criteria): float
    {
        $builder = $this->getQuery()->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks']);
        $this->access($builder, $criteria);
        $this->filter($builder, $criteria);
        $result = $builder->selectRaw('COUNT(*) as count')->get();
        return $result[0]->count ?? 0;
    }

    /**
     * @param Builder     $builder
     * @param CriteriaDto $criteria
     *
     * @return void
     */
    private function access(Builder $builder, CriteriaDto $criteria): void
    {
        /** @var User $user */
        $user = User::find($criteria->userId);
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

    private function filter(Builder $builder, CriteriaDto $criteria): void
    {
        // Строка поиска
        if ($criteria->filter->search ?? null) {
            $builder->where(function (Builder $query) use ($criteria) {
                $query->whereHas('company.entity', function (Builder $query) use ($criteria) {
                    $query->where('full_name', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('short_name', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('inn', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('kpp', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('ogrn', 'ilike', "%{$criteria->filter->search}%");
                });
                $query->orWhere('crm_deals.title', 'ilike', "%{$criteria->filter->search}%");
                $query->orWhereRaw('crm_deals.id::text = ?', $criteria->filter->search);
                $query->orWhereRaw('crm_deals.company_id::text = ?', $criteria->filter->search);
            });
        }
        // Менеджер по сделке
        if ($criteria->filter->managers && $criteria->filter->managers->type === UserCriteriaTypeEnum::MY) {
            $builder->where('crm_deals.manager_user_id', $criteria->userId);
        } elseif ($criteria->filter->managers && $criteria->filter->managers->type === UserCriteriaTypeEnum::LIST) {
            $builder->whereIn('crm_deals.manager_user_id', $criteria->filter->managers->selected);
        }
        // Дата создания
        if ($criteria->filter->createdAt && $criteria->filter->createdAt->hasFrom()) {
            $builder->whereDate('crm_deals.created_at', '>=', $criteria->filter->createdAt->from);
        }
        if ($criteria->filter->createdAt && $criteria->filter->createdAt->hasTo()) {
            $builder->whereDate('crm_deals.created_at', '<=', $criteria->filter->createdAt->to);
        }
        // Наименование сделки
        if (!empty($criteria->filter->title)) {
            $builder->where('crm_deals.title', 'ilike', "%{$criteria->filter->title}%");
        }
        // Доска
        if (!empty($criteria->filter->boards)) {
            $builder->whereIn('crm_deals.board_id', $criteria->filter->boards);
        }
        // Статус
        if (!empty($criteria->filter->states)) {
            $builder->whereIn('crm_deals.state', $criteria->filter->states);
        }
        if (!empty($criteria->filter->statesNot)) {
            $builder->whereNotIn('crm_deals.state', $criteria->filter->statesNot);
        }
        // Отдел
        if (!empty($criteria->filter->departments)) {
            $builder->whereIn('crm_deals.department_id', $criteria->filter->departments);
        }
        // Тип клиента
        if (!empty($criteria->filter->clientTypes)) {
            $builder->whereIn('crm_deals.client_type', $criteria->filter->clientTypes);
        }
        // Продукт
        if (!empty($criteria->filter->productTypes)) {
            $builder->whereIn('crm_deals.product_type', $criteria->filter->productTypes);
        }
        // Источник
        if (!empty($criteria->filter->sourceTypes)) {
            $builder->whereIn('crm_deals.source_type', $criteria->filter->sourceTypes);
        }
        // Канал источника
        if (!empty($criteria->filter->sourceChannels)) {
            $builder->whereIn('crm_deals.source_channel', $criteria->filter->sourceChannels);
        }
        // Сумма (сумма БГ + сумма кредита)
        if ($criteria->filter->sum && $criteria->filter->sum->hasFrom()) {
            $builder->whereRaw('(crm_deals.exec_sum::float + crm_deals.credit_sum::float) > ?', [$criteria->filter->sum->from]);
        }
        if ($criteria->filter->sum && $criteria->filter->sum->hasTo()) {
            $builder->whereRaw('(crm_deals.exec_sum::float + crm_deals.credit_sum::float) <= ?', [$criteria->filter->sum->to]);
        }
        // Дата оплаты
        if ($criteria->filter->paidFor && $criteria->filter->paidFor->hasFrom()) {
            $builder->whereDate('crm_deals.paid_for', '>=', $criteria->filter->paidFor->from);
        }
        if ($criteria->filter->paidFor && $criteria->filter->paidFor->hasTo()) {
            $builder->whereDate('crm_deals.paid_for', '<=', $criteria->filter->paidFor->to);
        }
        // Фильтр по компании
        if ($criteria->filter->hasCompanyCriteria()) {
            $builder->whereHas('company.entity', function (Builder $query) use ($criteria) {
                if (!empty($criteria->filter->companyInn)) {
                    $query->where('inn', $criteria->filter->companyInn);
                }
                if (!empty($criteria->filter->companyOgrn)) {
                    $query->where('ogrn', $criteria->filter->companyOgrn);
                }
                if (!empty($criteria->filter->companyName)) {
                    $query->where('full_name', 'ilike', "%{$criteria->filter->companyName}%");
                    $query->orWhere('short_name', 'ilike', "%{$criteria->filter->companyName}%");
                }
            });
        }
        // Фильтр по комиссии
        if ($criteria->filter->hasCommissionCriteria()) {
            $builder->whereHas('commission', function (Builder $query) use ($criteria) {
                // Оплачен ли ананас
                if (count($criteria->filter->isBudgetPaidFor ?? []) === 1) {
                    if (in_array(true, $criteria->filter->isBudgetPaidFor ?? [])) {
                        $query->whereNotNull('budget_paid_for');
                    } elseif (in_array(false, $criteria->filter->isBudgetPaidFor ?? [])) {
                        $query->whereNull('budget_paid_for');
                    }
                }
                // Дата оплаты ананаса
                if ($criteria->filter->budgetPaidFor && $criteria->filter->budgetPaidFor->hasFrom()) {
                    $query->whereDate('budget_paid_for', '>=', $criteria->filter->budgetPaidFor->from);
                }
                if ($criteria->filter->budgetPaidFor && $criteria->filter->budgetPaidFor->hasTo()) {
                    $query->whereDate('budget_paid_for', '<=', $criteria->filter->budgetPaidFor->to);
                }
                // Бюджет компании
                if ($criteria->filter->budgetCompany && $criteria->filter->budgetCompany->hasFrom()) {
                    $query->where('budget_company', '>=', $criteria->filter->budgetCompany->from);
                }
                if ($criteria->filter->budgetCompany && $criteria->filter->budgetCompany->hasTo()) {
                    $query->where('budget_company', '<=', $criteria->filter->budgetCompany->to);
                }
            });
        }
        // Фильтр по задачам
        if ($criteria->filter->hasTasksCriteria()) {
            $builder->whereHas('tasks', function (Builder $query) use ($criteria) {
                if ($criteria->filter->tasksClosedAt && $criteria->filter->tasksClosedAt->hasFrom()) {
                    $query->whereDate('finish_date', '>=', $criteria->filter->tasksClosedAt->from);
                }
                if ($criteria->filter->tasksClosedAt && $criteria->filter->tasksClosedAt->hasTo()) {
                    $query->whereDate('finish_date', '<=', $criteria->filter->tasksClosedAt->to);
                }
                if ($criteria->filter->tasksCreatedAt && $criteria->filter->tasksCreatedAt->hasFrom()) {
                    $query->whereDate('created_at', '>=', $criteria->filter->tasksCreatedAt->from);
                }
                if ($criteria->filter->tasksCreatedAt && $criteria->filter->tasksCreatedAt->hasTo()) {
                    $query->whereDate('created_at', '<=', $criteria->filter->tasksCreatedAt->to);
                }
                if (!empty($criteria->filter->tasksAuthor)) {
                    $query->whereIn('author_id', $criteria->filter->tasksAuthor);
                }
                if (!empty($criteria->filter->tasksResponsible)) {
                    $query->whereIn('responsible_id', $criteria->filter->tasksResponsible);
                }
                if (!empty($criteria->filter->tasksCurator)) {
                    $query->whereIn('responsible_curator_id', $criteria->filter->tasksCurator);
                }
                if (!empty($criteria->filter->tasksStatuses)) {
                    $query->whereIn('status', $criteria->filter->tasksStatuses);
                }
            });
        }
    }
}
