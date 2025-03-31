<?php

namespace App\Repository\Agent;

use App\Http\Dto\Agent\CriteriaDto;
use App\Models\Agent;
use App\Models\User;
use App\Repository\Agent\Dto\AgentDto;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Class AgentRepository
 *
 * @package App\Repository\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AgentRepository extends BaseAbstract
{
    /**
     * AgentRepository constructor.
     *
     * @param Agent $agent
     */
    public function __construct(Agent $agent)
    {
        parent::__construct($agent);
    }

    /**
     * Все с учетом фильтрации
     * Обычная пагинация
     *
     * @param CriteriaDto $criteria
     *
     * @return LengthAwarePaginator|Collection
     */
    public function allByCriteria(CriteriaDto $criteria): LengthAwarePaginator|Collection
    {
        $builder = $this->query
            ->select(['agents.*', 'entities.short_name', 'entities.inn'])
            ->leftJoin('entities', 'entities.id', '=', 'agents.entity_id');
        $this->access($builder, $criteria);
        $this->filter($builder, $criteria);
        $this->sort($builder, $criteria);
        return $criteria->paginate
            ? $builder->paginate($criteria->paginate->limit, ['*'], 'page', $criteria->paginate->page)
            : $builder->get();
    }

    public function create(AgentDto $dto): Agent
    {
        $agent = new Agent();

        $agent->type = $dto->type;
        $agent->last_name = $dto->last_name;
        $agent->first_name = $dto->first_name;
        $agent->middle_name = $dto->middle_name;
        $agent->birth_date = $dto->birth_date;
        $agent->entity_id = $dto->entity_id;
        $agent->contact_email = $dto->contact_email;
        $agent->contact_phone = $dto->contact_phone;
        $agent->contact_site = $dto->contact_site;
        $agent->save();

        return $agent;
    }

    public function update(Agent $agent, AgentDto $dto): Agent
    {
        $agent->type = $dto->type;
        $agent->position = $dto->position ?? $agent->position;
        $agent->last_name = $dto->last_name ?? $agent->last_name;
        $agent->first_name = $dto->first_name ?? $agent->first_name;
        $agent->middle_name = $dto->middle_name ?? $agent->middle_name;
        $agent->birth_date = $dto->birth_date ?? $agent->birth_date;
        $agent->contact_email = $dto->contact_email ?? $agent->contact_email;
        $agent->contact_phone = $dto->contact_phone ?? $agent->contact_phone;
        $agent->contact_site = $dto->contact_site ?? $agent->contact_site;
        $agent->entity_id = $dto->entity_id ?? $agent->entity_id;
        $agent->save();
        return $agent;
    }

    private function access(EloquentBuilder $query, CriteriaDto $criteria): void
    {
        /** @var User $user */
        $user = User::find($criteria->userId);
        if ($user->hasPermissionTo('agent.read')) {
            return;
        }
        if ($user->hasPermissionTo('agent.accessOnlyDepartment')) {
            $query->join('agent_employees', 'agent_employees.agent_id', '=', 'agents.id')
                ->whereIn('agent_employees.user_id', $user->department->users->pluck('id'));
            return;
        }
        $query->join('agent_employees', 'agent_employees.agent_id', '=', 'agents.id')
            ->where('agent_employees.user_id', $user->id);
    }

    /**
     * @param EloquentBuilder $query
     * @param CriteriaDto     $criteria
     *
     * @return void
     */
    private function filter(EloquentBuilder $query, CriteriaDto $criteria): void
    {
        $query->when(($criteria->filter->search), function (EloquentBuilder $builder) use ($criteria) {
            $builder->where(function (EloquentBuilder $query) use ($criteria) {
                $query->where('last_name', 'ilike', "%{$criteria->filter->search}%");
                $query->orWhere('first_name', 'ilike', "%{$criteria->filter->search}%");
                $query->orWhere('middle_name', 'ilike', "%{$criteria->filter->search}%");
                $query->orWhere('entities.short_name', 'ilike', "%{$criteria->filter->search}%");
                $query->orWhere('entities.full_name', 'ilike', "%{$criteria->filter->search}%");
                $query->orWhere('entities.inn', '=', $criteria->filter->search);
                $query->orWhere('entities.ogrn', '=', $criteria->filter->search);
            });
        });
    }

    /**
     * @param EloquentBuilder $query
     * @param CriteriaDto     $criteria
     *
     * @return void
     */
    private function sort(EloquentBuilder $query, CriteriaDto $criteria): void
    {
        if ($criteria->sort->column === 'name') {
            $criteria->sort->direction === 'desc'
                ? $query->orderByDesc('entities.short_name')->orderByDesc('last_name')
                : $query->orderBy('entities.short_name')->orderBy('last_name');
            return;
        }
        if ($criteria->sort->column === 'fio') {
            $criteria->sort->direction === 'desc'
                ? $query->orderByDesc('last_name')->orderByDesc('first_name')->orderByDesc('middle_name')
                : $query->orderBy('last_name')->orderBy('first_name')->orderBy('middle_name');
            return;
        }
        $criteria->sort->direction === 'desc'
            ? $query->orderByDesc($criteria->sort->column)
            : $query->orderBy($criteria->sort->column);
    }
}
