<?php

namespace App\Crm\Modules\Document\Repository;

use App\Crm\Models\CrmDealAccountingDocument;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AccountingDocumentRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDealAccountingDocument::class;
    }

    /**
     * @param array    $filter
     * @param int|null $page
     * @param int|null $limit
     *
     * @return LengthAwarePaginator
     */
    public function paginateAll(array $filter = [], ?int $page = null, ?int $limit = null): LengthAwarePaginator
    {
        $builder = $this->getQuery();
        $builder = $this->filter($builder, $filter);
        $builder = $builder->orderByDesc('created_at');
        return $builder->paginate($limit ?? 10, ['*'], 'page', $page ?? 1);
    }

    /**
     * @param Builder $builder
     * @param array   $filter
     *
     * @return Builder
     */
    private function filter(Builder $builder, array $filter = []): Builder
    {
        if (empty($filter)) {
            return $builder;
        }
//        if (!empty($filter['search'] ?? null)) {
//            $builder->where(function (Builder $query) use ($filter) {
//                $query->whereHas('company.entity', function (Builder $query) use ($filter) {
//                    $query->where('full_name', 'ilike', "%{$filter['search']}%");
//                    $query->orWhere('short_name', 'ilike', "%{$filter['search']}%");
//                    $query->orWhere('inn', 'ilike', "%{$filter['search']}%");
//                    $query->orWhere('kpp', 'ilike', "%{$filter['search']}%");
//                    $query->orWhere('ogrn', 'ilike', "%{$filter['search']}%");
//                });
//                $query->orWhere('crm_deals.title', 'ilike', "%{$filter['search']}%");
//                $query->orWhereRaw('crm_deals.id::text = ?', $filter['search']);
//                $query->orWhereRaw('crm_deals.company_id::text = ?', $filter['search']);
//            });
//        }
        return $builder;
    }
}
