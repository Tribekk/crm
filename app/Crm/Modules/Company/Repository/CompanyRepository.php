<?php

namespace App\Crm\Modules\Company\Repository;

use App\Crm\Models\CrmCompany;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use App\Crm\Modules\Company\Dto\CreateCompanyDto;
use Illuminate\Support\Collection;

class CompanyRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmCompany::class;
    }

    public function create(CreateCompanyDto $dto): CrmCompany
    {
        /** @var CrmCompany $model */
        $model = $this->performCreate($dto);

        return $model;
    }

    public function getAllWithRelations(): Collection
    {
        return $this->getQuery()->with('entity')->get();
    }
}
