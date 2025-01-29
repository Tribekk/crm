<?php

namespace App\Service\Act;

use App\Enums\BidStatusEnum;
use App\Models\AgentUser;
use App\Models\Bids\Bid;
use App\Service\Act\DTO\BidDTO;
use App\Service\Act\DTO\StatisticsDTO;
use Carbon\Carbon;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AgentDataSource
{
    /**
     * @var Carbon
     */
    public Carbon $from;

    /**
     * @var Carbon
     */
    public Carbon $to;

    /**
     * @param AgentUser $agent
     */
    public function __construct(
        public AgentUser $agent,
    )
    {
    }

    /**
     * @param AgentUser $agent
     *
     * @return static
     */
    public static function for(AgentUser $agent): self
    {
        return new self($agent);
    }

    /**
     * @param Carbon|string $date
     *
     * @return $this
     */
    public function from(Carbon|string $date): self
    {
        $this->from = Carbon::parse($date);
        return $this;
    }

    /**
     * @param Carbon|string $date
     *
     * @return $this
     */
    public function to(Carbon|string $date): self
    {
        $this->to = Carbon::parse($date);
        return $this;
    }

    /**
     * @param Carbon|string $date
     *
     * @return $this
     */
    public function forMonth(Carbon|string $date): self
    {
        $this->from = Carbon::parse($date)->startOfMonth();
        $this->to = Carbon::parse($date)->endOfMonth();
        return $this;
    }

    /**
     * Есть ли у агента выданные заявки за указанные даты
     *
     * @return bool
     */
    public function hasReleasedBids(): bool
    {
        return $this->makeBidsQuery()->exists();
    }

    /**
     * @return Builder
     */
    private function makeBidsQuery(): Builder
    {
        return Bid::query()
            ->join('extended_bids as eb', 'eb.bid_id', '=', 'bids.id')
            ->leftJoin('bid_offers as offer', function ($query) {
                $query->on('offer.bid_id', '=', 'bids.id')
                    ->on('offer.updated_at', '=',
                        DB::raw('(select max(updated_at) from bid_offers where bid_offers.bid_id = offer.bid_id)'))
                    ->where('offer.is_selected', true);
            })
            ->leftJoin('directory_banks as bank', function ($join) {
                $join->on(
                    DB::raw("bank.id::uuid"),
                    DB::raw("offer.bank_id::uuid")
                );
            })
            ->leftJoin('entity_users', 'entity_users.user_id', '=', 'bids.user_id')
            ->leftJoin('bid_meta', 'bid_meta.bid_id', '=', 'bids.id')
            ->where('bids.user_id', '=', $this->agent->user_id)
            ->whereBetween('eb.release_date', [$this->from, $this->to])
            ->whereIn('bids.status', BidStatusEnum::releaseStatuses());
    }

    /**
     * @return StatisticsDTO
     * @throws ClassNotFoundException
     */
    public function getStatistics(): StatisticsDTO
    {
        $result = $this->makeBidsQuery()
            ->selectRaw(
                'COUNT(bids.id) AS count,
                COALESCE(SUM(CAST(bids.exec_sum as double precision)), 0) as exec_sum,
                COALESCE(SUM(CAST(offer.final_commission as double precision)), 0) as final_commission,
                COALESCE(SUM(CAST(offer.bank_commission as double precision)), 0) as bank_commission,
                COALESCE(SUM(reward_value), 0) as total_reward_value'
            )
            ->first();

        if ($result === null) {
            $result = [
                'count' => 0,
                'exec_sum' => 0,
                'final_commission' => 0,
                'total_reward_value' => 0,
                'bank_commission' => 0,
            ];
        }

        /** @var StatisticsDTO $dto */
        $dto = ClassTransformer::transform(StatisticsDTO::class, $result->toArray());

        return $dto;
    }

    /**
     * @return Collection<BidDTO>
     */
    public function getBids(): Collection
    {
        return $this->makeBidsQuery()
            ->select(
                [
                    'bids.number_request',
                    'bids.bg_type',
                    'bids.exec_sum',
                    'eb.release_date',
                    'e.full_name as principal_full_name',
                    'e.inn as principal_inn',
                    'offer.final_commission',
                    'offer.reward_value',
                    'offer.reward_percent',
                    'offer.bank_commission',
                    'offer.tariff_value',
                    'eb.release_date',
                    'bank.full_name as bank'
                ]
            )
            ->join('entities as e', 'e.id', '=', 'bids.principal_id')
            ->orderBy('eb.release_date')
            ->get()
            ->map(function (Model $row) {
                $data = $row->toArray();
                $data['final_commission'] = (float)$data['final_commission'];
                $data['reward_value'] = (float)$data['reward_value'];
                $data['reward_percent'] = (float)$data['reward_percent'];
                $data['bank_commission'] = (float)$data['bank_commission'];
                $data['tariff_value'] = (float)$data['tariff_value'];
                return ClassTransformer::transform(BidDTO::class, $data);
            });
    }
}
