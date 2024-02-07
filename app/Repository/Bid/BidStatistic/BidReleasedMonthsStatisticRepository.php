<?php

namespace App\Repository\Bid\BidStatistic;

use App\Enums\BidStatusEnum;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class BidReleasedMonthsStatisticRepository
 *
 * @package App\Repository\Bid\BidStatistic
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidReleasedMonthsStatisticRepository
{
    /**
     * Список периодов, когда были выданы заявки
     *
     * @return Collection
     */
    public function getReleasedMonths(): Collection
    {
        $sql = "SELECT release_date FROM (
                    SELECT to_char(release_date, 'YYYY-MM-01') as release_date
                    FROM extended_bids
                    WHERE release_date IS NOT NULL
                    ORDER BY release_date DESC) as dates
                GROUP BY release_date;";
        return collect(DB::select($sql));
    }
}
