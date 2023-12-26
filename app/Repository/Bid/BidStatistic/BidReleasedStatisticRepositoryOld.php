<?php

namespace App\Repository\Bid\BidStatistic;

use Carbon\Carbon;
use App\Helpers\StatisticHelper;
use Illuminate\Support\Facades\DB;

/**
 * Class BidReleasedStatisticRepository
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class BidReleasedStatisticRepositoryOld
{
    /**
     * Получить статистику по выданным заявка с группировкой по количеству заявок
     *
     * @param string|Carbon $dateStart
     * @param string|Carbon $dateEnd
     * @param array|null    $bankSlug
     * @param string        $groupType
     * @param int|null      $curatorId
     * @param array         $filter
     *
     * @return array
     */
    public function getBidStatistic(Carbon|string $dateStart, Carbon|string $dateEnd, ?array $bankSlug = [], string $groupType = 'week', ?int $curatorId = null, $filter = []): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $dateFormat = StatisticHelper::convertGroupTypeToDate($groupType);
        $selectFormat = StatisticHelper::convertGroupTypeToCharDate($groupType);
        $whereBank = !empty($bankSlug) ? 'bank_slug in (' . implode(',', array_map(fn($slug) => "'" . $slug . "'", $bankSlug)) . ') and ' : '';

        $whereSum = '';
        if (!empty($filter['sumFrom'])) {
            $whereSum = 'bids.exec_sum >= ' . $filter['sumFrom'] . ' and ';
        }
        if (!empty($filter['sumTo'])) {
            $whereSum = 'bids.exec_sum <= ' . $filter['sumTo'] . ' and ';
        }
        $whereBank = !empty($bankSlug) ? 'bank_slug in (' . implode(',', array_map(fn($slug) => "'" . $slug . "'", $bankSlug)) . ') and ' : '';
        if ($curatorId !== null) {
            return DB::select(
                'select ' . $selectFormat . ' as date, CASE WHEN stat.count >0 THEN stat.count ELSE 0 END as count, CASE WHEN stat.sum >0 THEN round(stat.sum::numeric,2) ELSE 0 END as sum
            from generate_series(\'' . $start . '\', \'' . $end . '\', \'1 ' . $groupType . '\'::interval) i
            left join (
            select TO_CHAR(extended_bids.release_date, ' . $dateFormat . ') AS date, count(bids.id), SUM(bids.exec_sum)
            from bids
            left join users on users.id = bids.user_id
            left join extended_bids on extended_bids.bid_id = bids.id
            left join agent_users on agent_users.user_id = bids.user_id
            where agent_users.curator_id=' . $curatorId . ' and ' .
                'users.email != \'test@yofin.ru\' AND ' .
                $whereBank .
                $whereSum .
                'release_date BETWEEN \'' . $start . '\' AND \'' . $end . '\' group by date) as stat on stat.date = TO_CHAR(i, ' . $dateFormat . ')'
            );
        }

        return DB::select(
            'select ' . $selectFormat . ' as date, CASE WHEN stat.count >0 THEN stat.count ELSE 0 END as count, CASE WHEN stat.sum >0 THEN round(stat.sum::numeric,2) ELSE 0 END as sum
            from generate_series(\'' . $start . '\', \'' . $end . '\', \'1 ' . $groupType . '\'::interval) i
            left join (
            select TO_CHAR(extended_bids.release_date, ' . $dateFormat . ') AS date, count(bids.id), SUM(bids.exec_sum)
            from bids
            left join users on users.id = bids.user_id
            left join extended_bids on extended_bids.bid_id = bids.id
            where ' .
            'users.email != \'test@yofin.ru\' AND ' .
            $whereBank .
            $whereSum .
            'release_date BETWEEN \'' . $start . '\' AND \'' . $end . '\' group by date) as stat on stat.date = TO_CHAR(i, ' . $dateFormat . ')'
        );
    }


    /**
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param null|array $bankSlug
     * @param null|int $curatorId
     *
     * @return mixed
     */
    public function averageRates(Carbon|string $dateStart, Carbon|string $dateEnd, ?array $bankSlug = [], ?int $curatorId = null)
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $whereBank = !empty($bankSlug) ? 'bank_slug in (' . implode(',', array_map(fn($slug) => "'" . $slug . "'", $bankSlug)) . ') and ' : '';

        $baseQuery = '
        SELECT
            count(
							CASE WHEN bank_config.calc_reward_in_basic THEN
									CASE WHEN basic_commission = final_commission THEN 1 END
									ELSE
									CASE WHEN reward_value+basic_commission = final_commission THEN 1 END
							 END
						) as basic,
            count(CASE WHEN reward_excess > 0 THEN 1 END) as excess,
            count(
							CASE WHEN bank_config.calc_reward_in_basic THEN
									CASE WHEN basic_commission > final_commission THEN 1 END
									ELSE
									CASE WHEN reward_value+basic_commission < final_commission THEN 1 END
							 END

						) as downgrade
            from bids
            left join extended_bids on extended_bids.bid_id = bids.id
            left join bank_config on bank_config.bank_slug = bids.bank_slug
            INNER JOIN "commissions" ON "bids"."id" = "commissions"."bid_id"

        ';
        if ($curatorId !== null) {
            return DB::select(
                $baseQuery .
                'left join agent_users on agent_users.user_id = bids.user_id
            where agent_users.curator_id=' . $curatorId . ' and ' . $whereBank . 'release_date BETWEEN \'' . $start . '\' AND \'' . $end . '\''
            )[0];
        }
        return DB::select(
            $baseQuery .
            'where ' . $whereBank .
            'release_date BETWEEN \'' . $start . '\' AND \'' . $end . '\''
        )[0];
    }


    /**
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param null|array $bankSlug
     * @param null|int $curatorId
     *
     * @return array|int[]
     */
    public function conversion(Carbon|string $dateStart, Carbon|string $dateEnd, ?array $bankSlug = [], ?int $curatorId = null)
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $query = Bid::query()
            ->selectRaw('COUNT(bids.id) AS value, status')
            ->leftJoin('users', 'users.id', '=', 'bids.user_id')
            ->where('users.email', '!=', 'test@yofin.ru')
            ->whereBetween('bids.created_at', [$start, $end])
            ->where('hide', false)
            ->whereNull('multi_bank_parent_id')
            ->groupBy('status');

        if (!empty($bankSlug)) {
            $query->whereIn('bank_slug', array_map(fn($slug) => "'" . $slug . "'", $bankSlug));
        }

        if ($curatorId !== null) {
            $query->leftJoin('agent_users', 'curator_id', '=', $curatorId);
        }

        $resultQuery = $query->get();
        if (empty($resultQuery) || $resultQuery->isEmpty()) {
            return [
                'released' => 0,
                'approval' => 0,
                'sentToBank' => 0,
                'draft' => 0,
                'created' => 0,
            ];
        }
        $result = $resultQuery->mapWithKeys(function ($item, $key) {
            return [$item['status'] => $item['value']];
        });

        $getByKey = fn($array, $key) => isset($array[$key]) ? $array[$key] : 0;

        $conversion['released'] = $getByKey($result, '7') + $getByKey($result, '16');
        $conversion['approval'] = $conversion['released'] + $getByKey($result, '4') + $getByKey($result, '5') + $getByKey($result, '19') + $getByKey($result, '6') + $getByKey($result, '15');
        $conversion['sentToBank'] = $conversion['approval'] + $getByKey($result, '3') + $getByKey($result, '13') + $getByKey($result, '20') + $getByKey($result, '17');
        $conversion['draft'] = $conversion['sentToBank'] + $getByKey($result, '2') + $getByKey($result, '10') + $getByKey($result, '11') + $getByKey($result, '12') + $getByKey($result, '18');
        $conversion['created'] = $conversion['draft'] + $getByKey($result, '0') + $getByKey($result, '1');

        return $conversion;
    }

}
