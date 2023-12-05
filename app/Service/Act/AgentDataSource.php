<?php

namespace App\Service\Agent\Acts;

use Carbon\Carbon;
use App\Models\Bids\Bid;
use App\Models\AgentUser;
use App\Enums\BidStatusEnum;
use Illuminate\Support\Collection;
use ClassTransformer\ClassTransformer;
use App\Service\Agent\Acts\DTO\BidDTO;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Service\Agent\Acts\DTO\StatisticsDTO;

class AgentDataSource
{

    /**
     * @var array|null
     */
    protected array|null $excludedBankList = null;

    /**
     * @var \Carbon\Carbon
     */
    public Carbon $from;

    /**
     * @var \Carbon\Carbon
     */
    public Carbon $to;

    /**
     * @param \App\Models\AgentUser $agent
     */
    public function __construct(
        public AgentUser $agent,
    ) {
    }

    /**
     * @param \App\Models\AgentUser $agent
     *
     * @return static
     */
    public static function for(AgentUser $agent): self
    {
        return new self($agent);
    }

    /**
     * @param \Carbon\Carbon|string $date
     *
     * @return $this
     */
    public function from(Carbon|string $date): self
    {
        $this->from = Carbon::parse($date);
        return $this;
    }

    /**
     * @param \Carbon\Carbon|string $date
     *
     * @return $this
     */
    public function to(Carbon|string $date): self
    {
        $this->to = Carbon::parse($date);
        return $this;
    }

    /**
     * @param \Carbon\Carbon|string $date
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
     * @return \App\Service\Agent\Acts\DTO\StatisticsDTO
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function getStatistics(): StatisticsDTO
    {
        $result = $this->makeBidsQuery()
            ->selectRaw(
                'COUNT(bids.id) AS count,
                COALESCE(SUM(CAST(bids.exec_sum as double precision)), 0) as exec_sum,
                COALESCE(SUM(CAST(c.final_commission as double precision)), 0) as final_commission,
                COALESCE(SUM(final_reward), 0) as total_final_reward'
            )
            ->first();

        if ($result === null) {
            $result = [
                'count' => 0,
                'exec_sum' => 0,
                'final_commission' => 0,
                'total_final_reward' => 0,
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
                    'c.final_commission',
                    'c.final_reward',
                    'c.reward_percent',
                    'c.final_reward_percent',
                    'c.sub_rewards',
                    'eb.release_date',
                ]
            )
            ->join('entities as e', 'e.id', '=', 'bids.principal_id')
            ->orderBy('eb.release_date')
            ->get()
            ->map(function (Model $row) {
                $data = $row->toArray();
                $data['sub_rewards'] = json_decode($data['sub_rewards'], true) ?? [];
                $data['final_commission'] = (float)$data['final_commission'];
                $data['reward_percent'] = (float)$data['reward_percent'];
                $data['final_reward'] = (float)$data['final_reward'];
                $data['final_reward_percent'] = (float)$data['final_reward_percent'];
                return ClassTransformer::transform(BidDTO::class, $data);
            });
    }


    /**
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function makeBidsQuery(): Builder
    {
        return Bid::query()
            ->join('extended_bids as eb', 'eb.bid_id', '=', 'bids.id')
            ->join('bank_config', 'bank_config.bank_slug', '=', 'bids.bank_slug')
            ->leftJoin('commissions as c', 'c.bid_id', '=', 'bids.id')
            ->leftJoin('entity_users', 'entity_users.user_id', '=', 'bids.user_id')
            ->leftJoin('agent_entities', 'agent_entities.entity_id', '=', 'entity_users.entity_id')
            ->leftJoin('agent_users as referral_agent_users', 'referral_agent_users.id', '=', 'agent_entities.agent_id')
            ->leftJoin('bid_meta', 'bid_meta.bid_id', '=', 'bids.id')
            ->where(function (Builder $query) {
                $query->where('bids.user_id', '=', $this->agent->user_id);
                # Реферальные заявки
                $query->orWhere('referral_agent_users.user_id', '=', $this->agent->user_id);
            })
            ->whereBetween('eb.release_date', [$this->from, $this->to])
            ->whereIn('bids.status', BidStatusEnum::releaseStatuses());
    }

}
