<?php

namespace App\Crm\Modules\Company\Repository;

use App\Crm\Models\CrmCompany;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use App\Crm\Modules\Company\Dto\SaveCompanyDto;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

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
     * @return Collection<CrmCompany>
     */
    public function findByIds(array $ids): Collection
    {
        return $this->getQuery()->whereIn('id', $ids)->get();
    }

    public function searchByName(string $query, int $limit = 10): Collection
    {
        return $this->getQuery()
            ->whereHas('entity', function (EloquentBuilder $builder) use ($query) {
                $builder->where('full_name', 'ilike', "%{$query}%");
                $builder->orWhere('short_name', 'ilike', "%{$query}%");
            })
            ->limit($limit)
            ->get();
    }

    public function getHistory(CrmCompany $company): Collection
    {
        $events = $company->events
            ->merge($company->entity->events)
            ->merge($company->tasks()->with('responsibleUser', 'type')->get())
            ->merge($company->comments()->with('user')->get());

        return $events->sortBy('created_at');
    }

    public function getAllWithRelations(): Collection
    {
        return $this->getAllWithRelationsBuilder()->get();
    }

    private function getAllWithRelationsBuilder(): Builder
    {
        return $this->getQuery()->with('entity');
    }
}
