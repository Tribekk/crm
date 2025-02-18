<?php

declare(strict_types=1);

namespace App\Repository\Agent;

use App\Enums\AgentStatusEnum;
use App\Models\User;
use App\Models\User\AgentUser;
use App\Repository\BaseAbstract;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
     * Получение списка агентов
     *
     * @param Request $request
     *
     * @return AgentUserRepository
     */
    public function filterForAgentList(Request $request): self
    {
        $this->filterAll($request);

        $this->query->select(
            [
                'agent.id', 'entities.inn', 'entities.short_name', 'entities.full_name', 'agent.status', 'agent.activity',
                'users.fio', 'users.email', 'users.phone', 'users.created_at', 'users.is_blocked', 'users.birth_date',
                'curator.id as manager_id', 'curator.fio as curator_fio',
                DB::raw('(SELECT bids.created_at as created FROM bids where user_id = agent.user_id Order by bids.id desc limit 1)')
            ]
        );

        return $this;
    }

    /**
     * @param array $request
     *
     * @return AgentUserRepository
     */
    public function filterAll(Request $request): self
    {
        /** @var User $user */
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

        if (!empty($request['sort']['order_by'])) {
            $sortDirection = $request['sort']['direction'];
            if ($request['sort']['order_by'] === 'bids.active') {
                $this->query->orderByRaw('created ' . $sortDirection);
            } else {
                $this->query->orderBy($request['sort']['order_by'], $sortDirection);
            }
        } else {
            $this->query->orderBy('agent.id', 'desc');
        }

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
     * @param Request $request
     *
     * @return LengthAwarePaginator
     */
    public function paginate(Request $request): LengthAwarePaginator
    {
        return $this->query->paginate($request['itemsPerPage'] ?? 20, ['*'], 'page', $request['page'] ?? 1);
    }

    /**
     * @return Collection|array
     */
    public function getAll(): Collection|array
    {
        return $this->query->get();
    }

    /**
     * Получить количество агентов по каждому статусу (Новый, Документы подписаны, Активный)
     *
     * @return Collection
     */
    public function groupByStatus(): Collection
    {
        return DB::table('agent_users AS agent')
            ->selectRaw('agent.status, count(*)')
            ->groupBy('status')
            ->get();
    }
}
