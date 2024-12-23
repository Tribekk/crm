<?php

namespace App\Modules\Analytics\Repository\Analytics\GroupBy;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

class ConsolidatedBanksRepository extends AbstractDealAnalyticsRepository
{
    protected string $select = "SELECT issued_channel,
            SUM(crm_deal_commissions.rate) as rate,
            SUM(crm_deal_commissions.commission) as commission
        FROM crm_deals
        JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
        WHERE crm_deals.state = 'PAID'
          AND crm_deal_commissions.budget_payment_status = 'PAID'
          AND crm_deals.paid_for >= :from
          AND crm_deals.paid_for <= :to
        GROUP BY issued_channel";

    protected array $totalFields = [
        'rate',
        'commission',
    ];

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        $result = DB::select($this->select, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
        return array_merge($this->getTotal(collect($result)), [
            'items' => $result
        ]);
    }
}
