<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class PaidDealAnalyticsRepository
 *
 * Аналитика: P&L
 *
 * @package App\Modules\Analytics\Repository\Analytics\Deals
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class PaidDealAnalyticsRepository extends AbstractDealAnalyticsRepository
{
    protected array $totalFields = ['sum', 'rate', 'commission', 'income', 'income_manager', 'income_leader', 'company_income'];

    /**
     * @param FilterDTO    $filter
     * @param SortDTO|null $sort
     *
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array
    {
        $agentCommissionQuery = $this->agentCommissionQuery($filter);
        $budgetCommissionQuery = $this->budgetCommissionQuery($filter);
        $query = "SELECT * FROM (
                $agentCommissionQuery
                UNION
                $budgetCommissionQuery
            ) as commissions " . $this->sort($sort);

        $result = DB::select($query, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);

        $items = collect($result)->groupBy(['id'])->map(function ($items) {
            return [
                'id' => $items[0]->id,
                'deal_id' => $items[0]->deal_id,
                'deal_title' => $items[0]->deal_title,
                'period' => $items[0]->period,
                'full_name' => $items[0]->full_name,
                'inn' => $items[0]->inn,
                'product_type' => $items[0]->product_type,
                'paid_for' => $items[0]->paid_for,
                'issued_channel' => $items[0]->issued_channel,
                'profile_type' => $items[0]->profile_type,
                'sum' => $items[0]->sum,
                'rate' => $items[0]->rate,
                'commission' => $items[0]->commission,
                'source_type' => $items[0]->source_type,
                'client_type' => $items[0]->client_type,
                'income' => $items[0]->income,
                'manager_fio' => $items[0]->manager_fio,
                'income_manager' => $items[0]->income_manager,
                'leader_fio' => $items[0]->leader_fio,
                'income_leader' => $items[0]->income_leader,
                'company_income' => $items[0]->company_income,
                'accounting_comment' => $items[0]->accounting_comment,
                'agents' => collect($items)->map(function ($item) {
                    return [
                        'agent_name' => $item->agent_name,
                        'agent_commission' => $item->agent_commission,
                        'payment_status' => $item->payment_status,
                    ];
                })->toArray()
            ];
        })->values();
        return [
            'total' => $this->getTotal($items),
            'items' => $items
        ];
    }

    /**
     * @param string     $field
     * @param Collection $items
     *
     * @return int|float
     */
    protected function totalCalc(string $field, Collection $items): int|float
    {
        return match ($field) {
            'commission' => parent::totalCalc($field, $items),
            default => parent::totalCalc($field, $items),
        };
    }

    /**
     * @param FilterDTO $filter
     *
     * @return string
     */
    private function agentCommissionQuery(FilterDTO $filter): string
    {
        $query = "SELECT CONCAT('AGENT-', crm_deals.id) as id,
                crm_deals.id as deal_id,
                crm_deals.title as deal_title,
                crm_deals.accounting_comment as accounting_comment,
                TO_CHAR(crm_deals.paid_for, 'YYYY-MM-01') as period,
                entities.full_name,
                entities.inn,
                crm_deals.product_type,
                crm_deals.paid_for,
                crm_deals.issued_channel,
                crm_deals.profile_type,
                (crm_deals.exec_sum + crm_deals.credit_sum) as sum,
                crm_deal_commissions.rate, -- Тариф на банк/портал
                crm_deal_commissions.commission, -- Сумма комиссионного вознаграждения
                crm_deals.source_type,
                crm_deals.client_type,
                (CASE
                    WHEN (crm_deal_commissions.is_budget_empty = TRUE AND agents.type = 'FL')
                        THEN CONCAT(agents.last_name, ' ', agents.first_name)
                    WHEN crm_deal_commissions.is_budget_empty = TRUE
                        THEN agent_entity.short_name
                    END
                ) as agent_name, -- Наименование Агента
                (CASE
                    WHEN crm_deal_commissions.is_budget_empty = TRUE
                        THEN crm_deal_agents.commission
                    END
                ) as agent_commission, -- Комиссионное вознаграждение агента/клиента
                (CASE
                    WHEN crm_deal_commissions.is_budget_empty = TRUE
                        THEN crm_deal_agents.payment_status
                    END
                ) as payment_status, -- Статус оплаты агенту/клиенту
                crm_deal_commissions.income_by_commission as income, -- Доход ФКЦ (комиссия минус комиссия агентов)
                managers.fio as manager_fio,
                crm_deal_commissions.income_manager_by_commission as income_manager, -- ЗП Менеджера
                leader.fio as leader_fio, -- ФИО Руководителя
                crm_deal_commissions.income_leader_by_commission as income_leader, -- ЗП РОП
                crm_deal_commissions.net_income_by_commission as company_income -- Доходы компании (income - income_manager - income_leader)
        FROM crm_deals
        JOIN crm_states ON crm_states.id = crm_deals.state_id
        JOIN crm_companies ON crm_companies.id = crm_deals.company_id
        JOIN entities ON entities.id = crm_companies.entity_id
        JOIN users as managers ON managers.id = crm_deals.manager_user_id
        JOIN positions ON positions.id = managers.position_id
        JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
        LEFT JOIN departments ON departments.id = managers.department_id
        LEFT JOIN users as leader ON leader.id = departments.leader_user_id
        LEFT JOIN crm_deal_agents ON crm_deal_agents.deal_id = crm_deals.id
        LEFT JOIN crm_deal_agents ON crm_deal_agents.deal_id = crm_deals.id
        LEFT JOIN agents ON agents.id = crm_deal_agents.agent_id
        LEFT JOIN entities as agent_entity ON agent_entity.id = agents.entity_id
        WHERE crm_deals.deleted_at IS NULL
            AND crm_states.name = 'PAID'
            AND crm_deals.paid_for >= :from
            AND crm_deals.paid_for <= :to
            AND (managers.date_employment IS NULL OR managers.date_employment <= :to)
            AND (managers.date_dismissal IS NULL OR managers.date_dismissal > :from)
            AND positions.is_manager = TRUE
            ";
        return $query
            . $this->managerFilterRaw($filter)
            . $this->leaderFilterRaw($filter)
            . $this->profileTypeFilterRaw($filter)
            . $this->issuedTypeFilterRaw($filter);
    }

    /**
     * @param FilterDTO $filter
     *
     * @return string
     */
    private function budgetCommissionQuery(FilterDTO $filter): string
    {
        $query = "SELECT CONCAT('BUDGET-', crm_deals.id) as id,
               crm_deals.id as deal_id,
                crm_deals.title as deal_title,
                crm_deals.accounting_comment as accounting_comment,
               TO_CHAR(crm_deal_commissions.budget_paid_for, 'YYYY-MM-01') as period,
               entities.full_name,
               entities.inn,
               crm_deals.product_type,
               crm_deal_commissions.budget_paid_for as paid_for, -- Дата выдачи продукта = дата оплаты ананаса
               'AGENT' as issued_channel,
               crm_deals.profile_type,
               0 as sum,
               0 as rate, -- Тариф на банк/портал
               crm_deal_commissions.budget, -- Сумма комиссионного вознаграждения = ананас
               crm_deals.source_type,
               crm_deals.client_type,
               (CASE
                    WHEN agents.type = 'FL' THEN CONCAT(agents.last_name, ' ', agents.first_name)
                    ELSE agent_entity.short_name END
               ) as agent_name, -- Наименование Агента
               crm_deal_agents.commission as agent_commission, -- Комиссионное вознаграждение агента/клиента
               crm_deal_agents.payment_status, -- Статус оплаты агенту/клиенту
               crm_deal_commissions.income_by_budget as income, -- Доход ФКЦ (комиссия минус комиссия агентов)
               managers.fio as manager_fio,
               crm_deal_commissions.income_manager_by_budget as income_manager, -- ЗП Менеджера
               leader.fio as leader_fio, -- ФИО Руководителя
               crm_deal_commissions.income_leader_by_budget as income_leader, -- ЗП РОП
               crm_deal_commissions.net_income_by_budget as company_income -- Доходы компании (income - income_manager - income_leader)
        FROM crm_deals
        JOIN crm_states ON crm_states.id = crm_deals.state_id
        JOIN crm_companies ON crm_companies.id = crm_deals.company_id
        JOIN entities ON entities.id = crm_companies.entity_id
        JOIN users as managers ON managers.id = crm_deals.manager_user_id
        JOIN positions ON positions.id = managers.position_id
        JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
        LEFT JOIN departments ON departments.id = managers.department_id
        LEFT JOIN users as leader ON leader.id = departments.leader_user_id
        LEFT JOIN crm_deal_agents ON crm_deal_agents.deal_id = crm_deals.id
        LEFT JOIN agents ON agents.id = crm_deal_agents.agent_id
        LEFT JOIN entities as agent_entity ON agent_entity.id = agents.entity_id
        WHERE crm_deals.deleted_at IS NULL
            AND crm_states.name = 'PAID'
            AND crm_deal_commissions.budget_paid_for IS NOT NULL
            AND crm_deal_commissions.budget_paid_for >= :from
            AND crm_deal_commissions.budget_paid_for <= :to
            AND (managers.date_employment IS NULL OR managers.date_employment <= :to)
            AND (managers.date_dismissal IS NULL OR managers.date_dismissal > :from)
            AND positions.is_manager = TRUE
            ";
        return $query
            . $this->managerFilterRaw($filter)
            . $this->leaderFilterRaw($filter)
            . $this->profileTypeFilterRaw($filter)
            . $this->issuedTypeFilterRawByAgent($filter);
    }

    protected function issuedTypeFilterRawByAgent(FilterDTO $filter): string
    {
        if (!empty($filter->getIssuedTypes())) {
            $types = $filter->getImplodeIssuedTypes();
            return " AND 'AGENT' IN ($types) ";
        }
        return '';
    }

    /**
     * @param SortDTO|null $sort
     *
     * @return string
     */
    protected function sort(SortDTO|null $sort = null): string
    {
        return (is_null($sort) || $sort->isEmpty())
            ? 'ORDER BY commissions.paid_for'
            : parent::sort($sort);
    }
}
