<?php

namespace App\Modules\Crm\Modules\Company\Repository;

use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Modules\Base\Repository\AbstractRepository;
use App\Modules\Crm\Modules\Company\Dto\SaveCompanyDto;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Support\Collection;

class CompanyRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmCompany::class;
    }

    public function create(SaveCompanyDto $dto): CrmCompany
    {
        /** @var CrmCompany $model */
        $model = $this->performCreate($dto);

        return $model;
    }

    public function findBy(string $inn, string $ogrn): ?CrmCompany
    {
        /** @var CrmCompany $company */
        $company = $this->findByCriteria(compact('inn', 'ogrn'));

        return $company;
    }

    /**
     * @param array $ids
     *
     * @return Collection<CrmCompany>
     */
    public function findByIds(array $ids): Collection
    {
        return $this->getQuery()->whereIn('id', $ids)->get();
    }

    public function searchByNameAndInn(string $query, int $limit = 10): Collection
    {
        return $this->getQuery()
            ->whereHas('entity', function (EloquentBuilder $builder) use ($query) {
                $builder->where('full_name', 'ilike', "%{$query}%");
                $builder->orWhere('short_name', 'ilike', "%{$query}%");
                $builder->orWhere('inn', $query);
            })
            ->limit($limit)
            ->get();
    }

    public function getHistory(CrmCompany $company): Collection
    {
        $events = $company->events
            ->merge($company->entity->events)
            ->merge($company->tasks()->with(['responsibleUser', 'type'])->get())
            ->merge($company->comments()->with(['user', 'files'])->get());

        return $events->sortBy('created_at');
    }

    public function getAllWithRelations(): Collection
    {
        return $this->getAllWithRelationsBuilder()->get();
    }

    private function getAllWithRelationsBuilder(): Builder
    {
        return $this->getQuery()
            ->select([
                'crm_companies.*',
            ])
            ->join('entities', 'entities.id', '=', 'crm_companies.entity_id')
            ->with('entity');
    }

    public function paginateAllWithRelations(
        ?array $filter = [],
        ?array $sort = [],
        ?int   $page = null,
        ?int   $limit = null
    ): LengthAwarePaginator
    {
        $builder = $this->getAllWithRelationsBuilder();
        $builder = $this->filter($builder, $filter);
        $builder = $this->sort($builder, $sort);
        return $builder->paginate($limit ?? 10, ['*'], 'page', $page ?? 1);
    }

    private function filter(Builder $builder, ?array $filter = []): Builder
    {
        if (empty($filter)) {
            return $builder;
        }
        if (($filter['onlyMy'] ?? false) && auth()->check()) {
            $builder->where('responsible_user_id', auth()->user()->id ?? null);
        }
        if (!empty($filter['search'])) {
            $builder->whereHas('entity', function (Builder $query) use ($filter) {
                $query->where('full_name', 'ilike', "%{$filter['search']}%");
                $query->orWhere('short_name', 'ilike', "%{$filter['search']}%");
                $query->orWhere('inn', 'ilike', "%{$filter['search']}%");
            });
        }
        if (!empty($filter['name'])) {
            $builder->whereHas('entity', function (Builder $query) use ($filter) {
                $query->where('full_name', 'ilike', "%{$filter['name']}%");
                $query->orWhere('short_name', 'ilike', "%{$filter['name']}%");
            });
        }
        if (!empty($filter['inn'])) {
            $builder->whereHas('entity', function (Builder $query) use ($filter) {
                $query->where('inn', $filter['inn']);
            });
        }
        if (!empty($filter['ogrn'])) {
            $builder->whereHas('entity', function (Builder $query) use ($filter) {
                $query->where('ogrn', $filter['ogrn']);
            });
        }
        return $builder;
    }

    private function sort(Builder $builder, ?array $sort = []): Builder
    {
        if (empty($sort) || empty($sort['column']) || empty($sort['direction'])) {
            return $builder->orderBy('created_at', 'desc');
        }
        if ($sort['column'] === 'inn') {
            return $builder->orderBy('entities.inn', $sort['direction']);
        }
        if ($sort['column'] === 'ogrn') {
            return $builder->orderBy('entities.ogrn', $sort['direction']);
        }
        if ($sort['column'] === 'name') {
            return $builder->orderBy('entities.full_name', $sort['direction']);
        }
        return $builder->orderBy('created_at', $sort['direction']);
    }
}
