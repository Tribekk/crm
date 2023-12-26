<?php

namespace App\Repository\Bid\BidStatistic;

use App\Enums\BidStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\Bids\Bid;
use App\Models\User;
use App\Repository\BaseAbstract;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class BidReleasedStatisticRepository
 */
class BidLastReleasedStatisticRepository extends BaseAbstract
{
    /** @var array */
    protected array $filler = [];

    /** @var User */
    protected User $user;

    /**
     * BaseAbstract constructor.
     *
     * @param Bid|null $bid
     */
    public function __construct(Bid $bid = null)
    {
        parent::__construct($bid ?? new Bid());
        /** @var User $user */
        $user = Auth::user();
        $this->user = $user;
    }

    public function filter(array $filter): self
    {
        $this->filler = $filter;

        $this->query->join('entities as principal', 'bids.principal_id', '=', 'principal.id');
        $this->query->join('extended_bids as extended', 'bids.id', '=', 'extended.bid_id');

        if ($this->user->type === UserTypeEnum::TYPE_AGENT()->getValue()) {
            $this->query->where(function (EloquentBuilder $query) {
                $query->where('bids.user_id', '=', $this->user->id);
            });
        } elseif ($this->user->type === UserTypeEnum::TYPE_ENTITY()->getValue()) {
            $this->query->where(function (EloquentBuilder $query) {
                $query->where('bids.user_id', '=', $this->user->id);
                $query->orWhere('bid_principal_users.user_id', '=', $this->user->id);
            });
        }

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

    public function getAll(): array|Collection|\Illuminate\Support\Collection
    {
        return $this->query->get();
    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|LengthAwarePaginator
     */
    public function getPaginate(): \Illuminate\Contracts\Pagination\LengthAwarePaginator|LengthAwarePaginator
    {
        return $this->query->paginate($this->filler['itemsPerPage'] ?? 10, ['*'], 'page', $this->filler['page'] ?? 1);
    }
}
