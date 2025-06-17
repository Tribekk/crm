<?php

namespace App\Modules\Crm\Modules\Company\Service;

use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Models\User;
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
     * @param User       $user
     *
     * @return CrmCompany
     */
    public function updateOrCreate(CompanyDto $companyDto, User $user): CrmCompany
    {
        $company = $this->companyRepository->findBy($companyDto->inn, $companyDto->ogrn);
        return !$company ? $this->create($companyDto, $user) : $this->update($company, $companyDto, $user);
    }

    public function create(CompanyDto $companyDto, User $user): CrmCompany
    {
        $entity = $this->entityRepository->create($companyDto->entity);
        $companyDto->entity_id = $entity->id;
        CrmCompanyFullData::dispatch($entity);

        $company = $this->companyRepository->create($companyDto);

        $company->stackEvent(new CompanyCreated($company, $companyDto->user_id));

        $this->contactRepository->sync(Entity::class, $entity->id, $companyDto->entity->contacts, $user);

        return $company;
    }

    public function update(CrmCompany $company, CompanyDto $companyDto, User $user): CrmCompany
    {
        $entity = $this->entityRepository->update($company->entity, $companyDto->entity);
        CrmCompanyFullData::dispatch($entity);

        $company = $this->companyRepository->update($company, $companyDto);
        $company->stackEvent(new CompanyUpdated($company, $companyDto->user_id));

        $this->contactRepository->sync(Entity::class, $entity->id, $companyDto->entity->contacts, $user);

        return $company;
    }

    public function addComment(CrmCompany $company, AddCommentDto $dto): void
    {
        $company->comments()->create($dto->toArray());
    }
}
