<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ConsolidatedBanksRepository extends AbstractDealAnalyticsRepository
{
    protected string $select = "WITH stat as (SELECT issued_channel,
                organization_id,
                SUM(crm_deal_commissions.rate) as rate,
                SUM(crm_deal_commissions.commission) as commission
            FROM crm_deals
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deal_commissions.budget_paid_for IS NOT NULL
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
            GROUP BY issued_channel, organization_id)

        SELECT organizations.title as organization,
               stat.issued_channel,
               stat.rate,
               stat.commission
        FROM organizations
        JOIN stat ON stat.organization_id = organizations.id ";

    protected array $totalFields = [
        'rate',
        'commission',
    ];

    /**
     * @param FilterDTO    $filter
     * @param SortDTO|null $sort
     *
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array
    {
        $result = DB::select($this->select . $this->sort($sort), [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
        return array_merge($this->getTotal(collect($result)), [
            'items' => $this->prepare(collect($result))
        ]);
    }

    /**
     * @param SortDTO|null $sort
     *
     * @return string
     */
    protected function sort(SortDTO|null $sort = null): string
    {
        return (is_null($sort) || $sort->isEmpty())
            ? 'ORDER BY issued_channel'
            : parent::sort($sort);
    }

    private function prepare(Collection $items): Collection
    {
        return collect($items)->groupBy('organization')->map(function ($organizationItems, $key) {
            return array_merge($this->getTotal(collect($organizationItems)), [
                'items' => $organizationItems,
                'title' => $key
            ]);
        });
    }
}
