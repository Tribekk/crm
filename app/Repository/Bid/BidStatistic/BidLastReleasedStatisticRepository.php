<?php

namespace App\Repository\Bid\BidStatistic;

use App\Enums\BidStatusEnum;

/**
 * Class BidReleasedStatisticRepository
 */
class BidLastReleasedStatisticRepository extends BidStatisticRepository
{
    public function filter(array $filter): self
    {
        parent::filter($filter);

        $this->query->join('entities as principal', 'bids.principal_id', '=', 'principal.id');
        $this->query->join('extended_bids as extended', 'bids.id', '=', 'extended.bid_id');

        $this->query->where('bids.status', BidStatusEnum::RELEASED()->getValue());

        $this->query->select(
            [
                'bids.id', 'bids.number_request', 'bids.bg_type', 'bids.contract_type',
                'principal.inn as principal_inn', 'principal.short_name as principal_short_name',
                'extended.release_date',
            ]
        );

        $this->query->orderBy('extended.release_date');

        return $this;
    }
}
