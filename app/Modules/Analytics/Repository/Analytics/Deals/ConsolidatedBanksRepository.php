<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use App\Modules\Crm\Enums\DealIssuedChannel;
use App\Modules\Crm\Enums\DealProfileType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ConsolidatedBanksRepository extends AbstractDealAnalyticsRepository
{
    protected string $select = "SELECT issued_channel,
               profile_type,
               SUM(crm_deal_commissions.rate) as rate,
               SUM(crm_deal_commissions.commission) as commission
        FROM crm_deals
                 JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
                 JOIN crm_states ON crm_states.id = crm_deals.state_id
        WHERE crm_deals.deleted_at IS NULL
          AND crm_states.name = 'PAID'
          AND crm_deals.paid_for >= :from
          AND crm_deals.paid_for <= :to
        GROUP BY issued_channel, profile_type ";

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
        return collect($items)->groupBy('profile_type')->map(function ($profileTypeItems, $key) {
            return array_merge($this->getTotal(collect($profileTypeItems)), [
                'items' => collect($profileTypeItems)->map(function ($item) {
                    return array_merge((array)$item, [
                        'title' => $item->issued_channel ? DealIssuedChannel::from($item->issued_channel)->getTitle() : null
                    ]);
                }),
                'title' => $key ? DealProfileType::from($key)->getTitle() : null
            ]);
        })->sortBy('title');
    }
}
