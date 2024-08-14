<?php

namespace App\Crm\Modules\Company\Service;

use App\Crm\Models\CrmCompany;
use App\Crm\Modules\Base\Dto\CreateEntityDto;
use App\Crm\Modules\Base\Repository\EntityRepository;
use App\Crm\Modules\Company\Dto\CreateCompanyDto;
use App\Crm\Modules\Company\Repository\CompanyRepository;

class CompanyService
{
    public function __construct(
        private readonly CompanyRepository $companyRepository,
        private readonly EntityRepository  $entityRepository,
    )
    {
    }

    public function create(CreateCompanyDto $companyDto, CreateEntityDto $entityDto): CrmCompany
    {
        $entity = $this->entityRepository->create($entityDto);

        $companyDto->entity_id = $entity->id;
        return $this->companyRepository->create($companyDto);
    }
}
