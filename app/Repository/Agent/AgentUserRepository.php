<?php

declare(strict_types=1);

namespace App\Repository\Agent;

use Carbon\Carbon;
use App\Models\Bids\Bid;
use App\Models\User;
use App\Models\AgentUser;
use App\Enums\BidTagsEnum;
use App\Enums\UserTypeEnum;
use App\Enums\BidStatusEnum;
use Illuminate\Http\Request;
use App\Enums\AgentStatusEnum;
use App\Repository\BaseAbstract;
use App\Helpers\StatisticHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use App\Repository\Agent\DTO\UpdateAgent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class AgentRepository
 *
 * @package    App\Repository\API
 */
class AgentUserRepository extends BaseAbstract
{
    /**
     * AgentRepository constructor.
     *
     * @param null|AgentUser $agent
     */
    public function __construct(AgentUser $agent = null)
    {
        if (!$agent) {
            $agent = new AgentUser();
        }
        parent::__construct($agent);
    }

    /**
     * @param int $curatorId
     *
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Query\Builder[]|\Illuminate\Support\Collection
     */
    public function getAllByCurator(int $curatorId)
    {
        $this->query = DB::table('agent_users AS agent');
        $this->query->join('users', 'users.id', '=', 'agent.user_id');
        $this->query->leftJoin('users as curator', 'curator.id', '=', 'agent.manager_id');
        $this->query->join('entities', 'entities.id', '=', 'agent.entity_id');
        $this->query->where('agent.manager_id', '=', $curatorId);
        $this->query->select(['agent.id', 'entities.short_name', 'entities.full_name', 'users.fio']);
        return $this->query->get();
    }

    /**
     * @param array $request
     *
     * @return \App\Repository\Agent\AgentUserRepository
     */
    public function filterAll(Request $request): self
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $this->query = DB::table('agent_users AS agent');
        $this->query->join('users', 'users.id', '=', 'agent.user_id');
        $this->query->leftJoin('users as curator', 'curator.id', '=', 'agent.manager_id');
        $this->query->join('entities', 'entities.id', '=', 'agent.entity_id');

        if (!empty($request['filter']['activeAgentDateStart']) || !empty($request['filter']['activeAgentDateEnd'])) {
            $this->query->leftjoin(
                DB::raw(
                    '(
                SELECT bids.id, bids.created_at as created, bids.user_id
                FROM bids
                inner join agent_users on (agent_users.user_id = bids.user_id)
                Order by bids.id desc limit 1) as bids'
                ),
                'bids.user_id',
                '=',
                'agent.user_id'
            );
        }

        if (!empty($request['filter']['releasedAgentDateStart']) || !empty($request['filter']['releasedAgentDateEnd'])) {
            $this->query->leftjoin(
                DB::raw(
                    '(
                    SELECT eb.release_date as released, bids.user_id
                    FROM extended_bids as eb
                    LEFT JOIN bids ON (eb.bid_id = bids.id)
                    inner join agent_users on (agent_users.user_id = bids.user_id)
                    WHERE eb.bid_id = bids.id AND bids.user_id = agent_users.user_id AND bids.status = 7
                    ORDER BY eb.release_date DESC LIMIT 1
                ) as extended_bids'
                ),
                'extended_bids.user_id',
                '=',
                'agent.user_id'
            );
        }


        $this->query->whereNull('users.deleted_at');
        if ($request->boolean('filter.hideBlock', false)) {
            $this->query->where('users.is_blocked', false);
        }

        if ($request->boolean('filter.noCurator', false)) {
            $this->query->whereNull('agent.manager_id');
        }

        if ($request->has('filter.curator') && $request->filled('filter.curator')) {
            $this->query->where('curator.fio', 'ILIKE', '%' . $request['filter']['curator'] . '%');
        }

        if ($request->filled('filter.status')) {
            $this->query->where('agent.status', $request->get('filter.status'));
        }

        if ($request->filled('filter.activity')) {
            $this->query->where('agent.activity', $request->get('filter.activity'));
        }
        if (!empty($request['filter']['id'])) {
            $this->query->where('agent.id', $request['filter']['id']);
        }
        if (!empty($request['filter']['inn'])) {
            $this->query->where('entities.inn', 'LIKE', '%' . $request['filter']['inn'] . '%');
        }
        if (!empty($request['filter']['email'])) {
            $this->query->where('users.email', 'ILIKE', '%' . $request['filter']['email'] . '%');
        }
        if (!empty($request['filter']['name'])) {
            $this->query->where(
                function ($query) use ($request) {
                    $query->where('entities.short_name', 'ILIKE', '%' . $request['filter']['name'] . '%')
                        ->orWhere('entities.full_name', 'ILIKE', '%' . $request['filter']['name'] . '%');
                }
            );
        }
        if (!empty($request['filter']['fio'])) {
            $this->query->where('users.fio', 'ILIKE', '%' . $request['filter']['fio'] . '%');
        }
        if (!empty($request['filter']['statuses'])) {
            $this->query->whereIn('agent.status', $request['filter']['statuses']);
        }
        if (!empty($request['filter']['activities'])) {
            $this->query->whereIn('agent.activity', $request['filter']['activities']);
        }

        if (!empty($request['filter']['releasedAgentDateStart'])) {
            $this->query->where('released', '>=', $request['filter']['releasedAgentDateStart']);
        }
        if (!empty($request['filter']['releasedAgentDateEnd'])) {
            $this->query->where('released', '<=', $request['filter']['releasedAgentDateEnd']);
        }
        if (!empty($request['filter']['activeAgentDateStart'])) {
            $this->query->where('created', '>=', $request['filter']['activeAgentDateStart']);
        }
        if (!empty($request['filter']['activeAgentDateEnd'])) {
            $this->query->where('created', '<=', $request['filter']['activeAgentDateEnd']);
        }

        if ($request->boolean('filter.premium', false)) {
            $this->query->where('agent.priority_status', '>', 0);
        }

        if (!empty($request['filter']['tags'])) {
            $this->query->whereJsonContains('agent.tags', $request['filter']['tags']);
        }

        if ($request->boolean('filter.myAgents', false) && $user->hasRole('curator')) {
            $this->query->where('agent.manager_id', '=', $user->id);
        }

        if (!empty($request['sort']['order_by'])) {
            $sortDirection = $request['sort']['direction'];
            if ($request['sort']['order_by'] === 'extended_bids.released' || $request['sort']['order_by'] === 'bids.active') {
                if ($request['sort']['direction'] === 'desc') {
                    $sortDirection = $request['sort']['direction'] . ' NULLS LAST';
                }
            }

            if ($request['sort']['order_by'] === 'extended_bids.released') {
                $this->query->orderByRaw('released ' . $sortDirection);
            } else {
                if ($request['sort']['order_by'] === 'bids.active') {
                    $this->query->orderByRaw('created ' . $sortDirection);
                } else {
                    $this->query->orderBy($request['sort']['order_by'], $sortDirection);
                }
            }
        } else {
            $this->query->orderBy('agent.id', 'desc');
        }

        /*if (!$user->hasPermissionTo('agents.read-all')) {
            if ($user->hasRole('curator')) {
                $this->query->where(function ($query) use ($user) {
                    $query->where('agent.curator_id', '=', $user->id);
                    $query->orWhereRaw('agent.additional_curators::jsonb @> \'' . $user->id . '\'');
                });
            } elseif ($user->hasRole('declined-bids-manager')) {
                # Ищем агентов, у которых есть заявки с тэгом DECLINED_OVER_10_MILLION
                # И отображаем их для пользователей с ролью 'Менеджер отказных заявок'
                $this->query->leftjoin(
                    DB::raw(
                        '(
                            SELECT bids.id, bids.user_id
                            FROM bids
                            WHERE bids.tags::jsonb @> \'"' . BidTagsEnum::DECLINED_OVER_10_MILLION . '"\'
                            LIMIT 1
                        ) as declined_bids'
                    ),
                    'declined_bids.user_id',
                    '=',
                    'agent.user_id'
                );
                $this->query->whereNotNull('declined_bids.id');
            } else {
                # Пустой список
                $this->query->whereRaw('1 != 1');
            }
        }*/

        return $this;
    }

    /**
     * Получение списка агентов
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \App\Repository\Agent\AgentUserRepository
     */
    public function filterForAgentList(\Illuminate\Http\Request $request): self
    {
        $this->filterAll($request);

        $this->query->select(
            [
                'agent.id', 'entities.inn',  'entities.short_name', 'entities.full_name', 'agent.status', 'agent.activity',
                'users.fio', 'users.email', 'users.phone', 'users.created_at', 'users.is_blocked', 'users.birth_date',
                'curator.id as manager_id', 'curator.fio as curator_fio',
                'agent.banks', 'agent.products', 'agent.month_sum', 'agent.tags',
                'agent.comment', 'agent.priority_status',
                DB::raw('(SELECT bids.created_at as created FROM bids where user_id = agent.user_id Order by bids.id desc limit 1)'),
                DB::raw(
                    '(SELECT extended_bids.release_date FROM extended_bids WHERE extended_bids.bid_id = (
                SELECT bids.id FROM bids LEFT JOIN extended_bids eb ON (eb.bid_id = bids.id) WHERE bids.user_id = agent.user_id AND bids.status = 7 ORDER BY eb.release_date DESC LIMIT 1)) AS released'
                ),
            ]
        );

        return $this;
    }

    /**
     * Получение ближайших дней рождений агентов
     *
     * @param null|int $limit
     *
     * @return array
     */
    public function getUpcomingBirthdays()
    {
        $from = Carbon::now()->format('m-d');
        $to = Carbon::now()->addDays(10)->format('m-d');
        $query = User::query()
            ->leftJoin('agent_users', 'agent_users.user_id', '=', 'users.id')
            ->leftJoin('entities', 'entities.id', '=', 'agent_users.entity_id')
            ->where('agent_users.status', '=', AgentStatusEnum::ACTIVE())
            ->where('users.is_blocked', '=', false);

        if ($from <= $to) {
            return $query->whereRaw("to_char(birth_date, 'mm-dd') BETWEEN '{$from}' AND '{$to}'")->get();
        }

        return $query->where(function ($query) use ($from, $to) {
            $query->whereRaw("to_char(birth_date, 'mm-dd') BETWEEN '{$from}' AND '12-31'")
                ->orWhereRaw("to_char(birth_date, 'mm-dd') BETWEEN '01-01' AND '{$to}'");
        })->get();
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \App\Repository\Agent\AgentUserRepository
     */
    public function filterForExcel(\Illuminate\Http\Request $request): self
    {
        $this->filterAll($request);

        $this->query->select(
            [
                'agent.id', 'entities.short_name', 'entities.full_name', 'agent.status', 'users.fio',
                'users.email', 'users.phone', 'users.birth_date',
                'users.created_at', 'users.is_blocked',
                'curator.id as manager_id', 'curator.fio as curator_fio',
                'agent.banks', 'agent.products', 'agent.month_sum', 'agent.tags',
                DB::raw('(SELECT bids.created_at as created FROM bids where user_id = agent.user_id Order by bids.id desc limit 1)'),
                DB::raw(
                    '(SELECT extended_bids.release_date FROM extended_bids WHERE extended_bids.bid_id = (
                SELECT bids.id FROM bids WHERE bids.user_id = agent.user_id AND bids.status = 7 LIMIT 1)) AS released'
                ),
            ]
        );

        return $this;
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function paginate(Request $request): LengthAwarePaginator
    {
        return $this->query->paginate($request['itemsPerPage'] ?? 20, ['*'], 'page', $request['page'] ?? 1);
    }

    /**
     * @return \Illuminate\Support\Collection|array
     */
    public function getAll(): Collection|array
    {
        return $this->query->get();
    }

    /**
     * Получить количество агентов по каждому статусу (Новый, Документы подписаны, Активный)
     *
     * @return \Illuminate\Support\Collection
     */
    public function groupByStatus(): \Illuminate\Support\Collection
    {
        return DB::table('agent_users AS agent')
            ->selectRaw('agent.status, count(*)')
            ->groupBy('status')
            ->get();
    }

    /**
     * Общая статистика по агентам
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Support\Collection
     */
    public function getStatistics(Request $request): Collection
    {
        $this->filterAll($request);

        $this->query
            ->where('users.is_blocked', '=', false)
            ->select(['agent.id']);

        $effectiveAgentsQuery = clone $this->query;
        $effectiveAgentsQuery
            ->whereExists(function (QueryBuilder $query) {
                $query->select('bids.id')->from('bids')
                    ->whereColumn('bids.user_id', 'agent.user_id')
                    ->join('extended_bids', 'extended_bids.bid_id', '=', 'bids.id')
                    ->where('extended_bids.release_date', '>=', now()->subDays(90)->format('Y-m-d'));
            })->where('users.is_blocked', '=', false);

        $newAgentsQuery = clone $this->query;
        $newAgentsQuery->where('agent.status', AgentStatusEnum::NEW())->where('users.is_blocked', '=', false);

        $activeAgentsQuery = clone $this->query;
        $activeAgentsQuery
            ->whereExists(function (QueryBuilder $query) {
                $query->select('bids.id')->from('bids')
                    ->whereColumn('bids.user_id', 'agent.user_id')
                    ->where('bids.created_at', '>=', now()->subDays(90));
            })->where('users.is_blocked', '=', false);

        $result = [
            # Всего агентов
            'total' => $this->query->count(),
            # Эффективные (Кол-во агентов, которые за последние 90 дней выдали хотя бы 1 заявку)
            'effective' => $effectiveAgentsQuery->count(),
            # Активные (Кол-во агентов, которые за последние 90 дней создал минимум 1 заявку)
            'active' => $activeAgentsQuery->count(),
            # Новые агенты (со статусом 0)
            'new' => $newAgentsQuery->count(),
        ];

        return collect($result);
    }

}
