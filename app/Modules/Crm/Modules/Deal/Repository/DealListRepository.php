<?php

namespace App\Modules\Crm\Modules\Deal\Repository;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Dto\List\CriteriaDto;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

class DealListRepository extends BaseAbstract
{
    public function __construct(CrmDeal $deal)
    {
        parent::__construct($deal);
    }

    /**
     * @param CriteriaDto $criteria
     *
     * @return LengthAwarePaginator
     */
    public function allByCriteriaPaginate(CriteriaDto $criteria): LengthAwarePaginator
    {
        $builder = $this->getQuery()->select('*')->with(['company.entity', 'board', 'responsibleUser', 'commission', 'tasks']);
        $this->filter($builder, $criteria);
        return $builder->paginate($criteria->limit ?: PHP_INT_MAX, $criteria->page);
    }

    private function filter(Builder $builder, CriteriaDto $criteria): void
    {
        if ($criteria->filter->search ?? null) {
            $builder->where(function (Builder $query) use ($criteria) {
                $query->whereHas('company.entity', function (Builder $query) use ($criteria) {
                    $query->where('full_name', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('short_name', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('inn', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('kpp', 'ilike', "%{$criteria->filter->search}%");
                    $query->orWhere('ogrn', 'ilike', "%{$criteria->filter->search}%");
                });
                $query->orWhere('crm_deals.title', 'ilike', "%{$criteria->filter->search}%");
                $query->orWhereRaw('crm_deals.id::text = ?', $criteria->filter->search);
                $query->orWhereRaw('crm_deals.company_id::text = ?', $criteria->filter->search);
            });
        }
    }
}
