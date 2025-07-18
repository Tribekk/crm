<?php

namespace App\Repository\Agent;

use App\Http\Dto\Agent\CriteriaDto;
use App\Models\Agent;
use App\Models\Entity\Entity;
use App\Models\User;
use App\Repository\Agent\Dto\AgentDto;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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
        $builder = $this->query;
        $this->access($builder, $criteria);
        $this->filter($builder, $criteria);
        $this->sort($builder, $criteria);
        return $criteria->paginate
            ? $builder->paginate($criteria->paginate->limit, ['*'], 'page', $criteria->paginate->page)
            : $builder->get();
    }

    /**
     * Все ЮЛ агентов
     *
     *
     * @return Collection
     */
    public function allEntities(): Collection
    {
        return Entity::query()
            ->select('entities.*')
            ->join('agent_entities', 'agent_entities.entity_id', '=', 'entities.id')
            ->get();
    }

    public function create(AgentDto $dto): Agent
    {
        $agent = new Agent();
        return $this->update($agent, $dto);
    }

    public function update(Agent $agent, AgentDto $dto): Agent
    {
        $agent->type = $dto->type;
        $agent->platform = $dto->platform;
        $agent->category = $dto->category;
        $agent->position = $dto->position ?? $agent->position;
        $agent->name = $dto->name ?? $agent->name;
        $agent->last_name = $dto->last_name ?? $agent->last_name;
        $agent->first_name = $dto->first_name ?? $agent->first_name;
        $agent->middle_name = $dto->middle_name ?? $agent->middle_name;
        $agent->birth_date = $dto->birth_date ?? $agent->birth_date;
        $agent->contact_email = $dto->contact_email ?? $agent->contact_email;
        $agent->contact_phone = $dto->contact_phone ?? $agent->contact_phone;
        $agent->save();
        return $agent;
    }

    private function access(EloquentBuilder $builder, CriteriaDto $criteria): void
    {
        /** @var User $user */
        $user = User::find($criteria->userId);
        if ($user->hasPermissionTo('agent.limit.my')) {
            $builder->join('agent_employees', 'agent_employees.agent_id', '=', 'agents.id')
                ->where('agent_employees.user_id', $user->id);
            return;
        }
        if ($user->hasPermissionTo('agent.limit.department')) {
            $builder->join('agent_employees', 'agent_employees.agent_id', '=', 'agents.id')
                ->whereIn('agent_employees.user_id', $user->department->users->pluck('id'));
        }
    }

    /**
     * @param EloquentBuilder $builder
     * @param CriteriaDto     $criteria
     *
     * @return void
     */
    private function filter(EloquentBuilder $builder, CriteriaDto $criteria): void
    {
        $builder->when(($criteria->filter->search), function (EloquentBuilder $eloquentBuilder) use ($criteria) {
            $eloquentBuilder->where(function (EloquentBuilder $eloquentSubBuilder) use ($criteria) {
                $eloquentSubBuilder->where('last_name', 'ilike', "%{$criteria->filter->search}%");
                $eloquentSubBuilder->orWhere('first_name', 'ilike', "%{$criteria->filter->search}%");
                $eloquentSubBuilder->orWhere('middle_name', 'ilike', "%{$criteria->filter->search}%");
                $eloquentSubBuilder->orWhere('name', 'ilike', "%{$criteria->filter->search}%");
            });
            $eloquentBuilder->orWhere(function (EloquentBuilder $eloquentSubBuilder) use ($criteria) {
                $eloquentSubBuilder->whereHas('entities', function ($query) use ($criteria) {
                    $query->where('inn', $criteria->filter->search);
                    $query->orWhere('ogrn', $criteria->filter->search);
                    $query->orWhere('kpp', $criteria->filter->search);
                    $query->orWhere('short_name', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('full_name', 'ilike', "%{$criteria->filter->search}%");
                });
            });
        });
    }

    /**
     * @param EloquentBuilder $builder
     * @param CriteriaDto     $criteria
     *
     * @return void
     */
    private function sort(EloquentBuilder $builder, CriteriaDto $criteria): void
    {
        if ($criteria->sort->column === 'name') {
            $criteria->sort->direction === 'desc'
                ? $builder->orderByDesc('name')
                : $builder->orderBy('name');
            return;
        }
        if ($criteria->sort->column === 'fio') {
            $criteria->sort->direction === 'desc'
                ? $builder->orderByDesc('last_name')->orderByDesc('first_name')->orderByDesc('middle_name')
                : $builder->orderBy('last_name')->orderBy('first_name')->orderBy('middle_name');
            return;
        }
        $criteria->sort->direction === 'desc'
            ? $builder->orderByDesc($criteria->sort->column)
            : $builder->orderBy($criteria->sort->column);
    }
}
