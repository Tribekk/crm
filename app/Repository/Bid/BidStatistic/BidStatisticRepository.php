<?php

namespace App\Repository\Bid\BidStatistic;

use App\Enums\BidStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\Bids\Bid;
use App\Models\User;
use App\Repository\BaseAbstract;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

/**
 * Class BidStatisticRepository
 */
class BidStatisticRepository extends BaseAbstract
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

    /**
     * Фильтрация запроса
     *
     * @param array $filter
     *
     * @return $this
     */
    public function filter(array $filter): self
    {
        $this->filler = $filter;

        $this->query->leftJoin(
            'entity_users as bid_principal_users',
            'bid_principal_users.entity_id', '=', 'bids.principal_id'
        );

        if ($this->user->type === UserTypeEnum::TYPE_AGENT()->getValue()) {
            $this->query->where(function (EloquentBuilder $query) {
                $query->where('bids.user_id', '=', $this->user->id);
            });
        } elseif ($this->user->type === UserTypeEnum::TYPE_ENTITY()->getValue()) {
            $this->query->where(function (EloquentBuilder $query) {
                $query->where('bids.user_id', '=', $this->user->id);
                $query->orWhere('bid_principal_users.user_id', '=', $this->user->id);
            });
        } elseif ($this->user->type === UserTypeEnum::TYPE_EMPLOYEE()->getValue()) {
            if (!$this->user->hasRole('Администратор +') && !$this->user->hasRole('Администратор')) {
                $this->query->join('agent_users', 'bids.user_id', '=', 'agent_users.user_id');
                $this->query->where(function (EloquentBuilder $query) {
                    $query->where('bids.manager_id', '=', $this->user->id);
                    $query->orWhere(function (EloquentBuilder $subQuery) {
                        $subQuery->whereNull('bids.manager_id');
                        $subQuery->where('agent_users.manager_id', '=', $this->user->id);
                    });
                });
            }
        }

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
