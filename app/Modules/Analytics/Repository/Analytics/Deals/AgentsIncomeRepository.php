<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Facades\DB;

class AgentsIncomeRepository extends AbstractDealAnalyticsRepository
{
    protected string $select = "";

    protected array $totalFields = [
        'exec_sum',
        'income',
    ];

    /**
     * @param FilterDTO    $filter
     * @param SortDTO|null $sort
     *
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array
    {
        $query = "WITH incomes AS (SELECT
                TO_CHAR(crm_deal_commissions.budget_paid_for, 'yyyy-mm-01') as date,
                crm_deals.company_id,
                crm_deal_agents.agent_id,
                crm_deal_agents.entity_id,
                SUM(crm_deals.exec_sum + crm_deals.credit_sum) as exec_sum,
                SUM(crm_deal_agents.commission) as income
            FROM crm_deal_agents
            JOIN crm_deals ON crm_deals.id = crm_deal_agents.deal_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deal_commissions.budget_paid_for >= :from
                AND crm_deal_commissions.budget_paid_for <= :to"

                . $this->issuedTypeFilterRaw($filter)

                . " GROUP BY crm_deals.company_id,
                     crm_deal_agents.agent_id,
                     crm_deal_agents.entity_id,
                     TO_CHAR(crm_deal_commissions.budget_paid_for, 'yyyy-mm-01'))

        SELECT incomes.date,
            entities.short_name,
            entities.inn,
            incomes.exec_sum,
            incomes.income,
            (CASE
                WHEN agents.type = 'FL' THEN agents.name
                ELSE CONCAT(agents.name, ' / ИНН ', agent_entities.inn) END
            ) as agent_name
        FROM incomes
        JOIN crm_companies ON crm_companies.id = incomes.company_id
        JOIN entities ON entities.id = crm_companies.entity_id
        JOIN agents ON agents.id = incomes.agent_id
        LEFT JOIN entities as agent_entities ON agent_entities.id = incomes.entity_id "
            . $this->sort($sort);

        $result = DB::select($query, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
        return [
            'items' => $result,
            'total' => $this->getTotal(collect($result)),
        ];
    }

    /**
     * @param SortDTO|null $sort
     *
     * @return string
     */
    protected function sort(SortDTO|null $sort = null): string
    {
        return (is_null($sort) || $sort->isEmpty())
            ? 'ORDER BY date, short_name'
            : parent::sort($sort);
    }
}
