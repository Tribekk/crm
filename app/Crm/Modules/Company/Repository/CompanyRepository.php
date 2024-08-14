<?php

namespace App\Crm\Modules\Company\Repository;

use App\Crm\Models\CrmCompany;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use App\Crm\Modules\Company\Dto\SaveCompanyDto;
use Illuminate\Contracts\Database\Query\Builder;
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

    public function getAllWithRelations(): Collection
    {
        return $this->getAllWithRelationsBuilder()->get();
    }

    private function getAllWithRelationsBuilder(): Builder
    {
        return $this->getQuery()->with('entity');
    }
}
