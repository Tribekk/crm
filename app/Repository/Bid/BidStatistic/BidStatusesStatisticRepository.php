<?php

namespace App\Repository\Bid\BidStatistic;

use Illuminate\Support\Facades\DB;

/**
 * Class BidStatusesStatisticRepository
 */
class BidStatusesStatisticRepository extends BidStatisticRepository
{
    public function filter(array $filter): self
    {
        parent::filter($filter);

        $this->query->select(DB::raw('count(*) as amount, bids.status'));
        $this->query->groupBy('bids.status');

        return $this;
    }
}
