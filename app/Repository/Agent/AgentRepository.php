<?php

namespace App\Repository\Agent;

use App\Http\Dto\Agent\CriteriaDto;
use App\Models\Agent;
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
            ->join('entities', 'entities.id', '=', 'agents.entity_id');
        $this->filter($builder, $criteria);
        $this->sort($builder, $criteria);
        return $criteria->paginate
            ? $builder->paginate($criteria->paginate->limit, ['*'], 'page', $criteria->paginate->page)
            : $builder->get();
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
        $criteria->sort->direction === 'desc'
            ? $query->orderByDesc($criteria->sort->column)
            : $query->orderBy($criteria->sort->column);
    }
}
