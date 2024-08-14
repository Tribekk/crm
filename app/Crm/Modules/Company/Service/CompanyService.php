<?php

namespace App\Crm\Modules\Company\Service;

use App\Crm\Models\CrmCompany;
use App\Crm\Modules\Company\Dto\SaveCompanyDto;
use App\Crm\Modules\Company\Repository\CompanyRepository;
use App\Crm\Modules\Deal\Events\CompanyCreated;
use App\Crm\Modules\Deal\Events\CompanyUpdated;
use App\Models\Entity\Entity;

class CompanyService
{
    public function __construct(
        private readonly CompanyRepository $companyRepository,
    )
    {
    }

    public function create(SaveCompanyDto $companyDto): CrmCompany
    {
        $entity = $this->createEntity($companyDto);

        $company = new CrmCompany();
        $company->stackEvent(new CompanyCreated($company, $companyDto->currentUserId));

        $company->entity_id = $entity->id;
        $company->inn = $companyDto->inn;
        $company->ogrn = $companyDto->ogrn;
        $company->comments = $companyDto->comments;
        $company->warnings = $companyDto->warnings;
        $company->tags = $companyDto->tags;

        $company->save();

        return $company;
    }

    public function update(CrmCompany $company, SaveCompanyDto $companyDto): CrmCompany
    {
        $company->stackEvent(new CompanyUpdated($company, $companyDto->currentUserId));

        $company->comments = $companyDto->comments;
        $company->warnings = $companyDto->warnings;
        $company->tags = $companyDto->tags;

        $company->entity->stackEvent(new CompanyUpdated($company->entity, $companyDto->currentUserId));
        $company->entity->full_name = $companyDto->fullName;
        $company->entity->save();
        $company->save();

        return $company;
    }

    public function updateOrCreate(SaveCompanyDto $companyDto): CrmCompany
    {
        $company = $this->companyRepository->findBy($companyDto->inn, $companyDto->ogrn);

        if (!$company) {
            $company = $this->create($companyDto);
        } else {
            $company = $this->update($company, $companyDto);
        }

        return $company;
    }

    private function createEntity(SaveCompanyDto $dto): Entity
    {
        $entity = new Entity();

        $entity->inn = $dto->inn;
        $entity->ogrn = $dto->ogrn;
        $entity->full_name = $dto->fullName;
        $entity->save();

        return $entity;
    }
}
