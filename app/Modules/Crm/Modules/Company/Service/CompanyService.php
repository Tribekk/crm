<?php

namespace App\Modules\Crm\Modules\Company\Service;

use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmEntity as Entity;
use App\Modules\Crm\Modules\Company\Dto\AddCommentDto;
use App\Modules\Crm\Modules\Company\Repository\CompanyRepository;
use App\Modules\Crm\Modules\Company\Repository\Dto\CompanyDto;
use App\Modules\Crm\Modules\Deal\Events\CompanyCreated;
use App\Modules\Crm\Modules\Deal\Events\CompanyUpdated;
use App\Repository\Contact\ContactRepository;
use App\Repository\Entity\EntityRepository;

readonly class CompanyService
{
    public function __construct(
        private CompanyRepository $companyRepository,
        private EntityRepository  $entityRepository,
        private ContactRepository $contactRepository
    )
    {
    }

    /**
     * @param CompanyDto $companyDto
     *
     * @return CrmCompany
     */
    public function updateOrCreate(CompanyDto $companyDto): CrmCompany
    {
        $company = $this->companyRepository->findBy($companyDto->inn, $companyDto->ogrn);
        return !$company ? $this->create($companyDto) : $this->update($company, $companyDto);
    }

    public function create(CompanyDto $companyDto): CrmCompany
    {
        $entity = $this->entityRepository->create($companyDto->entity);
        $companyDto->entity_id = $entity->id;
        CrmCompanyFullData::dispatch($entity);

        $company = $this->companyRepository->create($companyDto);

        $company->stackEvent(new CompanyCreated($company, $companyDto->user_id));

        $this->contactRepository->sync(Entity::class, $entity->id, $companyDto->entity->contacts);

        return $company;
    }

    public function update(CrmCompany $company, CompanyDto $companyDto): CrmCompany
    {
        $entity = $this->entityRepository->update($company->entity, $companyDto->entity);
        CrmCompanyFullData::dispatch($entity);

        $company = $this->companyRepository->update($company, $companyDto);
        $company->stackEvent(new CompanyUpdated($company, $companyDto->user_id));

        $this->contactRepository->sync(Entity::class, $entity->id, $companyDto->entity->contacts);

        return $company;
    }

    public function addComment(CrmCompany $company, AddCommentDto $dto): void
    {
        $company->comments()->create($dto->toArray());
    }
}
