<?php

declare(strict_types=1);

namespace App\Repository\Statistics;

use Carbon\Carbon;
use App\Models\Bids\Bid;
use App\Repository\BaseAbstract;
use App\Helpers\StatisticHelper;
use Illuminate\Support\Facades\DB;

/**
 * Class BidCreatedStatisticRepository
 *
 * @package    App\Repository\API
 */
class BidCreatedStatisticRepository extends BaseAbstract
{
    /**
     * AgentRepository constructor.
     *
     * @param null|Bid $bid
     */
    public function __construct(Bid $bid = null)
    {
        if (!$bid) {
            $bid = new Bid();
        }
        parent::__construct($bid);
    }

    /**
     * Получить статистику по выданным заявка с группировкой по количеству заявок
     *
     * @param int           $userId
     * @param string|Carbon $dateStart
     * @param string|Carbon $dateEnd
     * @param string        $bankSlug
     * @param string        $groupType
     *
     * @return array
     */
    public function getBidStatistic(Carbon|string $dateStart, Carbon|string $dateEnd, ?array $bankSlug = [], string $groupType = 'week', ?int $curatorId = null, $filter): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $dateFormat = StatisticHelper::convertGroupTypeToDate($groupType);
        $selectFormat = StatisticHelper::convertGroupTypeToCharDate($groupType);
        $whereBank = !empty($bankSlug) ? 'bank_slug in (' . implode(',', array_map(fn ($slug) => "'" . $slug . "'", $bankSlug)) . ') and ' : '';
        $whereSum = '';
        if (!empty($filter['sumFrom'])) {
            $whereSum = 'bids.exec_sum >= ' . $filter['sumFrom'] . ' and ';
        }
        if (!empty($filter['sumTo'])) {
            $whereSum = 'bids.exec_sum <= ' . $filter['sumTo'] . ' and ';
        }
        if ($curatorId !== null) {
            return DB::select(
                'select ' . $selectFormat . ' as date, CASE WHEN stat.count >0 THEN stat.count ELSE 0 END as count, CASE WHEN stat.sum >0 THEN round(stat.sum::numeric,2) ELSE 0 END as sum
            from generate_series(\'' . $start . '\', \'' . $end . '\', \'1 ' . $groupType . '\'::interval) i
            left join (
            select TO_CHAR(bids.created_at, ' . $dateFormat . ') AS date, count(bids.id), SUM(bids.exec_sum)
            from bids
            left join users on users.id = bids.user_id
            left join extended_bids on extended_bids.bid_id = bids.id
            left join agent_users on agent_users.user_id = bids.user_id
            where hide=false AND multi_bank_parent_id is null AND '.
                'users.email != \'test@yofin.ru\' AND '.
                'agent_users.curator_id=' . $curatorId . ' and ' .
                $whereBank .
                $whereSum .
                'bids.created_at BETWEEN \'' . $start . '\' AND \'' . $end . '\' group by date) as stat on stat.date = TO_CHAR(i, ' . $dateFormat . ')'
            );
        }

        return DB::select(
            'select ' . $selectFormat . ' as date, CASE WHEN stat.count >0 THEN stat.count ELSE 0 END as count, CASE WHEN stat.sum >0 THEN round(stat.sum::numeric,2) ELSE 0 END as sum
            from generate_series(\'' . $start . '\', \'' . $end . '\', \'1 ' . $groupType . '\'::interval) i
            left join (
            select TO_CHAR(bids.created_at, ' . $dateFormat . ') AS date, count(bids.id), SUM(bids.exec_sum)
            from bids
            left join users on users.id = bids.user_id
            left join extended_bids on extended_bids.bid_id = bids.id
            where hide=false AND multi_bank_parent_id is null AND ' .
            'users.email != \'test@yofin.ru\' AND '.
            $whereBank .
            $whereSum .
            'bids.created_at BETWEEN \'' . $start . '\' AND \'' . $end . '\' group by date) as stat on stat.date = TO_CHAR(i, ' . $dateFormat . ')'
        );
    }
}
