<?php

declare(strict_types=1);

namespace App\Repository\Statistics;

use App\Models\User;
use Carbon\Carbon;
use App\Models\Bids\Bid;
use App\Enums\BidStatusEnum;
use App\Helpers\StatisticHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

/**
 * Class BidStatisticRepository
 *
 * @package    App\Repository\API
 */
class BidStatisticRepository
{
    /**
     * Получение списка заявок для клиента/агента
     *
     * @param string $userId
     *
     * @return array|Collection
     */
    public function calendarStatistic(string $userId): Collection|array
    {
        return Bid::query()
            ->where('user_id', '=', $userId)
            ->whereDate('created_at', '>=', Carbon::now()->subMonths(6))
            ->select([DB::raw("to_char(created_at,'YYYY-MM-DD') as date"), DB::raw('count(id)')])
            ->groupBy('date')
            ->get()
            ->map(
                function ($item) {
                    return [
                        $item['date'],
                        $item['count'],
                    ];
                }
            );
    }

    /**
     * @param string $userId
     * @param string $from
     * @param string $to
     * @param User   $targetUser - пользователь для которого формируем статистику
     *
     * @return array
     */
    public function getBidsByPeriod(string $userId, string $from, string $to, User $targetUser): array
    {
        $bids = Bid::query()
            ->selectRaw(
                'bids.number_request,
                    bids.id,
                    bids.bank_slug,
                    c.final_reward,
                    c.final_reward_percent,
                    e.short_name as principal_full_name,
                    bids.exec_sum as exec_sum'
            )
            ->join('agent_users as au', 'au.user_id', '=', 'bids.user_id')
            ->join('extended_bids as eb', 'eb.bid_id', '=', 'bids.id')
            ->join('entities as e', 'e.id', '=', 'bids.principal_id')
            ->leftJoin('commissions as c', 'c.bid_id', '=', 'bids.id')
            ->where('bids.user_id', '=', $userId)
            ->whereIn('bids.status', BidStatusEnum::releaseStatuses())
            ->orderBy('eb.release_date')
            ->limit(10)
            ->get();

        $totalBids = Bid::query()
            ->select(['bids.exec_sum'])
            ->join('agent_users as au', 'au.user_id', '=', 'bids.user_id')
            ->join('extended_bids as eb', 'eb.bid_id', '=', 'bids.id')
            ->leftJoin('commissions as c', 'c.bid_id', '=', 'bids.id')
            ->whereBetween('eb.release_date', [$from, $to])
            ->where('bids.user_id', '=', $userId)
            ->whereIn('bids.status', BidStatusEnum::releaseStatuses())
            ->get();

        return [
            'items' => $bids,
            'totalExecSum' => $totalBids->sum('exec_sum'),
            'releasedCount' => $totalBids->count(),
        ];
    }

    /**
     * @param string $userId
     *
     * @return array
     */
    public function getStatisticsBidCount(string $userId): array
    {
        $totalBids = Bid::query()
            ->where('bids.user_id', '=', $userId)
            ->count();

        $releasedCount = Bid::query()
            ->where('bids.user_id', '=', $userId)
            ->whereIn('bids.status', BidStatusEnum::releaseStatuses())
            ->count();

        $workBids = Bid::query()
            ->where('bids.user_id', '=', $userId)
            ->whereNotIn(
                'bids.status',
                [
                    BidStatusEnum::NOT_ADMITTED()->getValue(),
                    BidStatusEnum::DRAFT()->getValue(),
                    BidStatusEnum::CLIENT_DECLINED()->getValue(),
                    BidStatusEnum::BANK_DECLINED()->getValue(),
                    BidStatusEnum::PRESCORE_DECLINED()->getValue(),
                    BidStatusEnum::CLOSED()->getValue(),
                    BidStatusEnum::REMOVED()->getValue(),
                    BidStatusEnum::RELEASED()->getValue(),
                ]
            )
            ->count();

        return [
            'total' => $totalBids,
            'released' => $releasedCount,
            'work' => $workBids,
        ];
    }

    /**
     * Получить статистику по выданным заявка с группировкой по количеству заявок
     *
     * @param string|Carbon $dateStart
     * @param string|Carbon $dateEnd
     * @param string        $userId
     *
     * @return array
     */
    public function getBidCreatedStatistic(Carbon|string $dateStart, Carbon|string $dateEnd, string $userId): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $dateFormat = StatisticHelper::convertGroupTypeToDate('week');
        $selectFormat = StatisticHelper::convertGroupTypeToCharDate('week');

        return DB::select(
            'select ' . $selectFormat . ' as date, CASE WHEN stat.count >0 THEN stat.count ELSE 0 END as count, CASE WHEN stat.sum >0 THEN round(stat.sum::numeric,2) ELSE 0 END as sum
            from generate_series(\'' . $start . '\', \'' . $end . '\', \'1 ' . 'week' . '\'::interval) i
            left join (
            select TO_CHAR(bids.created_at, ' . $dateFormat . ') AS date, count(bids.id), SUM(bids.exec_sum)
            from bids
            left join extended_bids on extended_bids.bid_id = bids.id
            where bids.user_id=\'' . $userId . '\' and ' .
            'created_at BETWEEN \'' . $start . '\' AND \'' . $end . '\' group by date) as stat on stat.date = TO_CHAR(i, ' . $dateFormat . ')'
        );
    }

    /**
     * Получить статистику по выданным заявка с группировкой по количеству заявок
     *
     * @param string|Carbon $dateStart
     * @param string|Carbon $dateEnd
     * @param string        $userId
     *
     * @return array
     */
    public function getBidReleasedStatistic(Carbon|string $dateStart, Carbon|string $dateEnd, string $userId): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $dateFormat = StatisticHelper::convertGroupTypeToDate('week');
        $selectFormat = StatisticHelper::convertGroupTypeToCharDate('week');

        return DB::select(
            'select ' . $selectFormat . ' as date, CASE WHEN stat.count >0 THEN stat.count ELSE 0 END as count, CASE WHEN stat.sum >0 THEN round(stat.sum::numeric,2) ELSE 0 END as sum
            from generate_series(\'' . $start . '\', \'' . $end . '\', \'1 ' . 'week' . '\'::interval) i
            left join (
            select TO_CHAR(extended_bids.release_date, ' . $dateFormat . ') AS date, count(bids.id), SUM(bids.exec_sum)
            from bids
            left join extended_bids on extended_bids.bid_id = bids.id
            where bids.user_id=\'' . $userId . '\' and ' .
            'release_date BETWEEN \'' . $start . '\' AND \'' . $end . '\' group by date) as stat on stat.date = TO_CHAR(i, ' . $dateFormat . ')'
        );
    }

    /**
     * Получение списка заявок для клиента/агента
     *
     * @param Carbon|string $dateFrom
     * @param Carbon|string $dateTo
     * @param string|null   $userId
     *
     * @return array
     */
    public function getStatusStatistic(Carbon|string $dateFrom, Carbon|string $dateTo, ?string $userId = null): array
    {
        $data = Bid::query()
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->select(['status', DB::raw('count(id)')])
            ->groupBy('status');

        if ($userId !== null) {
            $data->where('bids.user_id', '=', $userId);
        }

        $data = $data->get();

        $submittedCount = collect($data)->sum('count');
        $workingCount = collect($data)->whereNotIn(
            'status',
            [
                BidStatusEnum::NOT_ADMITTED()->getValue(),
                BidStatusEnum::DRAFT()->getValue(),
                BidStatusEnum::CLIENT_DECLINED()->getValue(),
                BidStatusEnum::BANK_DECLINED()->getValue(),
                BidStatusEnum::PRESCORE_DECLINED()->getValue(),
                BidStatusEnum::CLOSED()->getValue(),
                BidStatusEnum::REMOVED()->getValue(),
                BidStatusEnum::RELEASED()->getValue(),
            ]
        )->sum('count');

        $matchingCount = collect($data)->whereIn(
            'status',
            [
                BidStatusEnum::PROPOSAL_SENT()->getValue(),
                BidStatusEnum::PROPOSAL_ACCEPTED()->getValue(),
                BidStatusEnum::PROPOSAL_PREPARATION()->getValue(),
                BidStatusEnum::WAITING_SIGNING()->getValue(),
                BidStatusEnum::MATCHING()->getValue(),
            ]
        )
            ->sum('count');

        return [
            'statuses' => $data,
            'submittedCount' => $submittedCount,
            'workingCount' => $workingCount,
            'matchingCount' => $matchingCount,
        ];
    }

    /**
     * @param Carbon|string $dateStart
     * @param Carbon|string $dateEnd
     * @param string        $userId
     *
     * @return array|int[]
     */
    public function funnelCreatedCountBids(Carbon|string $dateStart, Carbon|string $dateEnd, string $userId): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $query = Bid::query()
            ->selectRaw(
                'COUNT(bids.id) AS value, status'
            )
            ->where('user_id', '=', $userId)
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('status');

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

        $getByKey = fn ($array, $key) => isset($array[$key]) ? $array[$key] : 0;

        $conversion['released'] = $getByKey($result, '7') + $getByKey($result, '16');
        $conversion['approval'] = $conversion['released'] + $getByKey($result, '4') + $getByKey($result, '5') + $getByKey($result, '19') + $getByKey(
                $result,
                '6'
            ) + $getByKey($result, '15');
        $conversion['sentToBank'] = $conversion['approval'] + $getByKey($result, '3') + $getByKey($result, '13') + $getByKey($result, '20') + $getByKey(
                $result,
                '17'
            );
        $conversion['draft'] = $conversion['sentToBank'] + $getByKey($result, '2') + $getByKey($result, '10') + $getByKey($result, '11') + $getByKey(
                $result,
                '12'
            ) + $getByKey($result, '18');
        $conversion['created'] = $conversion['draft'] + $getByKey($result, '0') + $getByKey($result, '1');
        $conversion['declined'] = $getByKey($result, '10') + $getByKey($result, '11') + $getByKey($result, '12');

        return $conversion;
    }

    /**
     * @param Carbon|string $dateStart
     * @param Carbon|string $dateEnd
     * @param string        $userId
     *
     * @return array|int[]
     */
    public function funnelCreatedSumBids(Carbon|string $dateStart, Carbon|string $dateEnd, string $userId): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $query = Bid::query()
            ->selectRaw(
                'SUM(bids.exec_sum) AS value, status'
            )
            ->where('user_id', '=', $userId)
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('status');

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

        $getByKey = fn ($array, $key) => isset($array[$key]) ? $array[$key] : 0;

        $conversion['released'] = $getByKey($result, '7') + $getByKey($result, '16');
        $conversion['approval'] = $conversion['released'] + $getByKey($result, '4') + $getByKey($result, '5') + $getByKey($result, '19') + $getByKey(
                $result,
                '6'
            ) + $getByKey($result, '15');
        $conversion['sentToBank'] = $conversion['approval'] + $getByKey($result, '3') + $getByKey($result, '13') + $getByKey($result, '20') + $getByKey(
                $result,
                '17'
            );
        $conversion['draft'] = $conversion['sentToBank'] + $getByKey($result, '2') + $getByKey($result, '10') + $getByKey($result, '11') + $getByKey(
                $result,
                '12'
            ) + $getByKey($result, '18');
        $conversion['created'] = $conversion['draft'] + $getByKey($result, '0') + $getByKey($result, '1');
        $conversion['declined'] = $getByKey($result, '10') + $getByKey($result, '11') + $getByKey($result, '12');

        return $conversion;
    }

    /**
     * @param Carbon|string $dateStart
     * @param Carbon|string $dateEnd
     * @param string        $userId
     *
     * @return array|int[]
     */
    public function getPercentageReleased(Carbon|string $dateStart, Carbon|string $dateEnd, string $userId): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $query = Bid::query()
            ->selectRaw(
                'COUNT(bids.id) AS value, status'
            )
            ->where('user_id', '=', $userId)
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('status');

        $resultQuery = $query->get();
        if (empty($resultQuery) || $resultQuery->isEmpty()) {
            return [
                'released' => 0,
                'work' => 0,
                'declined' => 0,
            ];
        }
        $result = $resultQuery->mapWithKeys(function ($item) {
            return [$item['status'] => $item['value']];
        });

        $getByKey = fn ($array, $key) => $array[$key] ?? 0;

        $conversion['released'] = $getByKey($result, '7') + $getByKey($result, '16');
        $conversion['work'] =
            $getByKey($result, '2') + $getByKey($result, '3') +
            $getByKey($result, '4') + $getByKey($result, '5') +
            $getByKey($result, '6') + $getByKey($result, '13') +
            $getByKey($result, '15') + $getByKey($result, '17') +
            $getByKey($result, '19') + $getByKey($result, '20');

        $conversion['declined'] =
            $getByKey($result, '0') + $getByKey($result, '1') +
            $getByKey($result, '10') + $getByKey($result, '11') +
            $getByKey($result, '12') + $getByKey($result, '18');

        return $conversion;
    }

    /**
     * @param Carbon|string $dateStart
     * @param Carbon|string $dateEnd
     * @param string        $userId
     *
     * @return array
     */
    public function getConversion(Carbon|string $dateStart, Carbon|string $dateEnd, string $userId): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $query = Bid::query()
            ->selectRaw(
                'COUNT(bids.id) AS value, status'
            )
            ->where('user_id', '=', $userId)
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('status');

        $resultQuery = $query->get();
        if (empty($resultQuery) || $resultQuery->isEmpty()) {
            return [
                'approvalRate' => 0,
                'issuedRate' => 0,
            ];
        }
        $allCount = $resultQuery->sum('value');

        $result = $resultQuery->mapWithKeys(function ($item, $key) {
            return [$item['status'] => $item['value']];
        });

        $getByKey = fn ($array, $key) => $array[$key] ?? 0;

        $released = $getByKey($result, '7') + $getByKey($result, '16');
        $approval = $released + $getByKey($result, '4') + $getByKey($result, '5') + $getByKey($result, '19') + $getByKey($result, '6')
            + $getByKey($result, '15');

        return [
            'approvalRate' => $allCount !== 0 ? round($approval / $allCount * 100, 2) : 0,
            'issuedRate' =>  $approval !== 0 ? round($released / $approval * 100, 2) : 0,
        ];
    }

    /**
     * @param Carbon|string $dateStart
     * @param Carbon|string $dateEnd
     * @param string        $userId
     *
     * @return array|int[]
     */
    public function getIncome(Carbon|string $dateStart, Carbon|string $dateEnd, string $userId): array
    {
        return [
            'averageRatePercent' => 0,
            'amountIncome' => 0,
        ];
    }

    /**
     * @param Carbon|string $dateStart
     * @param Carbon|string $dateEnd
     * @param string        $userId
     *
     * @return null|string
     */
    public function getFavoriteBank(Carbon|string $dateStart, Carbon|string $dateEnd, string $userId): ?string
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $bids = Bid::query()
            ->selectRaw('bank_slug, count(*) as count')
            ->whereBetween('created_at', [$start, $end])
            ->where('user_id', '=', $userId)
            ->groupBy('bank_slug')
            ->orderByDesc('count')
            ->first();
        if (!empty($bids)) {
            return $bids->bank_slug;
        }
        return null;
    }

    /**
     * @param Carbon|string $dateStart
     * @param Carbon|string $dateEnd
     * @param string        $userId
     *
     * @return null|int
     */
    public function getFavoriteProduct(Carbon|string $dateStart, Carbon|string $dateEnd, string $userId): ?int
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $bids = Bid::query()
            ->selectRaw('contract_type, count(*) as count')
            ->where('user_id', '=', $userId)
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('contract_type')
            ->orderByDesc('count')
            ->first();
        if (!empty($bids)) {
            return $bids->contract_type;
        }
        return null;
    }

}
