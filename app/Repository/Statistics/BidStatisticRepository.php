<?php

declare(strict_types=1);

namespace App\Repository\Statistics;

use App\Models\User;
use Carbon\Carbon;
use App\Models\Bids\Bid;
use App\Enums\UserTypeEnum;
use App\Enums\BidStatusEnum;
use App\Helpers\StatisticHelper;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use function \count;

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
     * @param int $userId
     *
     * @return array|Collection
     */
    public function calendarStatistic(int $userId): Collection|array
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
     * Получение списка последних активных заявок
     *
     * @param int $userId
     * @param array|null $filter
     * @return LengthAwarePaginator
     */
    public function latestReleased(int $userId, ?array $filter = []): LengthAwarePaginator
    {
        $query = Bid::query()
            ->where('user_id', '=', $userId)
            ->whereIn('status', [
                BidStatusEnum::RELEASED()->getValue(),
            ])
            ->join('extended_bids as eb', 'eb.bid_id', '=', 'bids.id')
            ->join('entities as e', 'e.id', '=', 'bids.principal_id')
            ->leftJoin('commissions as c', 'c.bid_id', '=', 'bids.id')
            ->select(
                [
                    'bids.number_request',
                    'bids.id',
                    'bids.bank_slug',
                    'bids.status',
                    'e.short_name as principal_full_name',
                    'c.sub_rewards',
                    'c.final_reward',
                    'c.final_reward_percent',
                    'c.tariff_value as tariff_value',
                    'c.tariff_type as tariff_type',
                    'c.actual_rate as actual_rate',
                ]
            )
            ->orderBy('id', 'desc')
            ->when($filter['year'] ?? false, function (Builder $builder) use ($filter) {
                $builder->whereYear('eb.release_date', $filter['year']);
            })
            ->when($filter['month'] ?? false, function (Builder $builder) use ($filter) {
                $builder->whereMonth('eb.release_date', $filter['month']);
            });

        $bids = $query->paginate($filter['itemsPerPage'] ?? 6, ['*'], 'page', $filter['page'] ?? 1);

        foreach ($bids->items() as &$bid) {
            $mode = 'agent';
            if (Auth::user()->type === UserTypeEnum::TYPE_SUB_AGENT()->getValue() && isset($bid->sub_rewards['sub_agent'])) {
                $mode = 'sub_agent';
            }
            if (Auth::user()->type === UserTypeEnum::TYPE_ADMIN()->getValue()) {
                $mode = 'main';
            }

            $subRewards = json_decode($bid['sub_rewards'] ?? '{}', true) ?: [];
            $bid['final_reward'] = $subRewards[$mode]['final_reward'] ?? null;
            $bid['final_reward_percent'] = $subRewards[$mode]['final_reward_percent'] ?? null;
        }

        return $bids;
    }

    /**
     * @param int    $userId ID пользователя
     * @param string $from
     * @param string $to
     *
     * @return int[]
     */
    public function getStatsByPeriod(int $userId, string $from, string $to): array
    {
        $result = Bid::query()
            ->selectRaw(
                'COUNT(bids.id) AS count,
                SUM(CAST(bids.exec_sum as double precision)) as exec_sum,
                SUM(CAST(c.final_commission as double precision)) as final_commission,
                SUM(CAST(c.final_reward as double precision)) as total_final_reward'
            )
            ->leftJoin('commissions as c', 'c.bid_id', '=', 'bids.id')
            ->whereBetween('eb.release_date', [$from, $to])
            ->where('bids.user_id', '=', $userId)
            ->whereIn('bids.status', BidStatusEnum::releaseStatuses())
            ->first();

        if ($result === null) {
            return [
                'count' => 0,
                'exec_sum' => 0,
                'final_commission' => 0,
                'total_final_reward' => 0,
            ];
        }

        return $result->toArray();
    }

    /**
     * @param int|string $userId
     * @param string $from
     * @param string $to
     * @param User $targetUser - пользователь для которого формируем статистику
     * @return array
     */
    public function getBidsByPeriod(int|string $userId, string $from, string $to, User $targetUser): array
    {
        $bids = Bid::query()
            ->selectRaw(
                'bids.number_request,
                    bids.id,
                    bids.bank_slug,
                    c.final_reward,
                    c.final_reward_percent,
                    c.sub_rewards,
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

        $mode = 'agent';
        if ($targetUser->isSubAgent() && isset($bid['subRewards']['sub_agent'])) {
            $mode = 'sub_agent';
        } else if ($targetUser->isAdmin()) {
            $mode = 'main';
        }

        foreach ($bids as $bid) {
            $bid['final_reward'] = $bid['sub_rewards'][$mode]['final_reward'] ?? null;
            $bid['final_reward_percent'] = $bid['sub_rewards'][$mode]['finalRewardPercent'] ?? null;
            unset($bid['subRewards']);
        }

        $totalBids = Bid::query()
            ->select(['sub_rewards', 'bids.exec_sum'])
            ->join('agent_users as au', 'au.user_id', '=', 'bids.user_id')
            ->join('extended_bids as eb', 'eb.bid_id', '=', 'bids.id')
            ->leftJoin('commissions as c', 'c.bid_id', '=', 'bids.id')
            ->whereBetween('eb.release_date', [$from, $to])
            ->where('bids.user_id', '=', $userId)
            ->whereIn('bids.status', BidStatusEnum::releaseStatuses())
            ->get()
            ->map(function ($record) {
                $result = $record->toArray();
                $result['sub_rewards'] = json_decode($result['sub_rewards'] ?? '{}', true);
                return $result;
            });

        return [
            'items' => $bids,
            'totalFinalReward' => $totalBids->sum(function ($record) use ($mode) {
                return $record['sub_rewards'][$mode]['final_reward'] ?? 0.0;
            }),
            'totalExecSum' => $totalBids->sum('exec_sum'),
            'avgPercent' => $totalBids->avg(function ($record) use ($mode) {
                return $record['sub_rewards'][$mode]['final_reward_percent'] ?? 0.0;
            }),
            'releasedCount' => $totalBids->count(),
        ];
    }

    /**
     * @param int|string $userId
     *
     * @return array
     */
    public function getStatisticsBidCount(int|string $userId): array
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
     * @param int           $userId
     *
     * @return array
     */
    public function getBidCreatedStatistic(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): array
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
            where bids.user_id=' . $userId . ' and ' .
            'created_at BETWEEN \'' . $start . '\' AND \'' . $end . '\' group by date) as stat on stat.date = TO_CHAR(i, ' . $dateFormat . ')'
        );
    }

    /**
     * Получить статистику по выданным заявка с группировкой по количеству заявок
     *
     * @param string|Carbon $dateStart
     * @param string|Carbon $dateEnd
     * @param int           $userId
     *
     * @return array
     */
    public function getBidReleasedStatistic(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): array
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
            where bids.user_id=' . $userId . ' and ' .
            'release_date BETWEEN \'' . $start . '\' AND \'' . $end . '\' group by date) as stat on stat.date = TO_CHAR(i, ' . $dateFormat . ')'
        );
    }

    /**
     * Получение списка заявок для клиента/агента
     *
     * @param \Carbon\Carbon|string $dateFrom
     * @param \Carbon\Carbon|string $dateTo
     * @param null|int              $userId
     *
     * @return array
     */
    public function getStatusStatistic(Carbon|string $dateFrom, Carbon|string $dateTo, ?int $userId = null): array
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
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param int                   $userId
     *
     * @return mixed
     */
    public function averageRates(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): mixed
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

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
        return DB::select(
            $baseQuery .
            'where bids.user_id=' . $userId . ' and ' .
            'release_date BETWEEN \'' . $start . '\' AND \'' . $end . '\''
        )[0];
    }

    /**
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param int                   $userId
     *
     * @return array|int[]
     */
    public function funnelCreatedCountBids(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): array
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
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param int                   $userId
     *
     * @return array|int[]
     */
    public function funnelCreatedSumBids(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): array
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
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param int                   $userId
     *
     * @return array|int[]
     */
    public function getPercentageReleased(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): array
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
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param int                   $userId
     *
     * @return array
     */
    public function getConversion(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): array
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
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param int                   $userId
     *
     * @return array
     */
    public function getConversionByBank(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $resultQuery = Bid::query()
            ->selectRaw('status, bank_slug, count(*)')
            ->where('bank_slug', '!=', '')
            ->where('user_id', '=', $userId)
            ->whereBetween('created_at', [$start, $end])
            ->groupByRaw('status, bank_slug')
            ->get()
            ->toArray();

        if (empty($resultQuery)) {
            return [];
        }
        $banks = collect($resultQuery)->groupBy('bank_slug');
        $result = [];
        foreach ($banks as $bankSlug => $value) {
            $stat = collect($value)->groupBy('status');
            $getByKey = fn ($key) => isset($stat[$key]) ? $stat[$key][0]['count'] : 0;

            $released = $getByKey('7') + $getByKey('16');
            $approval = $released + $getByKey('4') + $getByKey('5') + $getByKey('19') + $getByKey('6') + $getByKey('15');
            $created = collect($stat)->sum('count');
            $result[$bankSlug] = [
                'released' => $released,
                'approval' => $approval,
                'created' => $created,
            ];
        }
        return $result;
    }

    /**
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param int                   $userId
     *
     * @return array|int[]
     */
    public function getIncome(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): array
    {
        $start = Carbon::parse($dateStart)->format('Y-m-d 00:00:01');
        $end = Carbon::parse($dateEnd)->format('Y-m-d 23:59:59');

        $bids = Bid::query()
            ->select(['c.sub_rewards'])
            ->join('extended_bids as eb', 'eb.bid_id', '=', 'bids.id')
            ->leftJoin('commissions as c', 'c.bid_id', '=', 'bids.id')
            ->leftJoin('entity_users', 'entity_users.user_id', '=', 'bids.user_id')
            ->leftJoin('agent_entities', 'agent_entities.entity_id', '=', 'entity_users.entity_id')
            ->leftJoin('agent_users as referral_agent_users', 'referral_agent_users.id', '=', 'agent_entities.agent_id')
            ->where(function (Builder $query) use ($userId) {
                $query->where('bids.user_id', '=', $userId);
                # Реферальные заявки
                $query->orWhere('referral_agent_users.user_id', '=', $userId);
            })
            ->whereBetween('eb.release_date', [$start, $end])
            ->whereIn('bids.status', BidStatusEnum::releaseStatuses())
            ->whereNotIn('bids.bank_slug', $this->getExcludedBankList())
            ->get();

        if ($bids === null || $bids->count() === 0) {
            return [
                'averageRatePercent' => 0,
                'amountIncome' => 0,
            ];
        }

        $percentSum = 0;
        $income = 0;
        foreach ($bids as $bid) {
            $subRewards = json_decode($bid['sub_rewards'] ?? '', true);
            $percentSum += $subRewards['agent']['final_reward_percent'] ?? 0;
            $income += $subRewards['agent']['final_reward'] ?? 0;
        }

        return [
            'averageRatePercent' => $percentSum / count($bids),
            'amountIncome' => $income,
        ];
    }

    /**
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param int                   $userId
     *
     * @return null|string
     */
    public function getFavoriteBank(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): ?string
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
     * @param \Carbon\Carbon|string $dateStart
     * @param \Carbon\Carbon|string $dateEnd
     * @param int                   $userId
     *
     * @return null|int
     */
    public function getFavoriteProduct(Carbon|string $dateStart, Carbon|string $dateEnd, int $userId): ?int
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

    /**
     * @return array
     */
    private function getExcludedBankList(): array
    {
        return BankConfig::excludedFromAgentActs()->get()->pluck('bank_slug')->toArray();
    }
}
