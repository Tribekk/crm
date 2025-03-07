<?php

namespace App\Modules\Crm\Modules\Document\Repository;

use App\Modules\Crm\Models\CrmDealAccountingDocument;
use App\Modules\Crm\Modules\Base\Repository\AbstractRepository;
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
        $builder = $this->getQuery()->with([
            'document',
            'deal',
            'deal.company.entity',
            'deal.customer',
            'deal.organization.entity'
        ]);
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
        if (!empty($filter['search'] ?? null)) {
            $builder->where(function (Builder $query) use ($filter) {
                $query->whereHas('deal', function (Builder $query) use ($filter) {
                    $query->where('title', 'ilike', "%{$filter['search']}%");
                });
                $query->orWhereHas('document', function (Builder $query) use ($filter) {
                    $query->where('title', 'ilike', "%{$filter['search']}%");
                });
                $query->orWhereHas('deal.company.entity', function (Builder $query) use ($filter) {
                    $query->where('full_name', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('short_name', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('inn', $filter['search']);
                    $query->orWhere('kpp', $filter['search']);
                    $query->orWhere('ogrn', $filter['search']);
                });
                $query->orWhereHas('deal.customer', function (Builder $query) use ($filter) {
                    $query->where('full_name', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('short_name', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('inn', $filter['search']);
                    $query->orWhere('kpp', $filter['search']);
                    $query->orWhere('ogrn', $filter['search']);
                });
                $query->orWhereHas('deal.organization.entity', function (Builder $query) use ($filter) {
                    $query->where('full_name', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('short_name', 'ilike', "%{$filter['search']}%");
                    $query->orWhere('inn', $filter['search']);
                    $query->orWhere('kpp', $filter['search']);
                    $query->orWhere('ogrn', $filter['search']);
                });
                $query->orWhere('title', 'ilike', "%{$filter['search']}%");
            });
        }
        if (!empty($filter['date']['from'] ?? null)) {
            $builder->whereDate('crm_deal_accounting_documents.date', '>=', $filter['date']['from']);
        }
        if (!empty($filter['date']['to'] ?? null)) {
            $builder->whereDate('crm_deal_accounting_documents.date', '<=', $filter['date']['to']);
        }
        if (!empty($filter['organizations'] ?? null)) {
            $builder->whereHas('deal.organization', function (Builder $query) use ($filter) {
                $query->whereIn('id', $filter['organizations']);
            });
        }
        // dd($filter);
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
