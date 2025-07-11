<?php

namespace App\Service\CompanySearch\Mapper;

use App\Enums\CompanySourceEnum;
use App\Enums\FounderTypeEnum;
use App\Models\Entity\EntityDirector;
use App\Modules\Crm\Models\CrmCompany;
use App\Service\CompanySearch\Dto\CompanyDto;
use App\Service\CompanySearch\Dto\DirectorCompanyDto;
use App\Service\CompanySearch\Dto\DirectorDto;
use App\Service\CompanySearch\Dto\DirectorPersonDto;
use App\Source\EgrulItsoftRu\Dto\DirectorDto\DirectorDto as EgrulDirectorDto;

class DirectorDtoMapper
{
    /**
     * @param EntityDirector $director
     *
     * @return DirectorDto
     */
    public static function byModel(EntityDirector $director): DirectorDto
    {
        $dto = new DirectorDto();
        if ($director->type() === FounderTypeEnum::PERSON) {
            $dto->person = new DirectorPersonDto();
            $dto->person->firstName = $director->person->first_name ?? null;
            $dto->person->lastName = $director->person->last_name ?? null;
            $dto->person->middleName = $director->person->middle_name ?? null;
            $dto->position = $director->position ?? null;
        } else {
            $dto->type = FounderTypeEnum::COMPANY;
            $dto->company = new DirectorCompanyDto();
            $dto->company->fullName = $director->company()->full_name ?? null;
            $dto->company->inn = $director->person->last_name ?? null;
        }
        $dto->powerDocument = $director->power_document ?? null;
        return $dto;
    }

    public static function byEgrul(EgrulDirectorDto $director): DirectorDto
    {
        $dto = new DirectorDto();
        if ($director->type === FounderTypeEnum::PERSON) {
            $dto->person = new DirectorPersonDto();
            $dto->person->firstName = $director->person->firstName ?? null;
            $dto->person->lastName = $director->person->lastName ?? null;
            $dto->person->middleName = $director->person->middleName ?? null;
            $dto->position = $director->person->position ?? null;
        } else {
            $dto->type = FounderTypeEnum::COMPANY;
            $dto->company = new DirectorCompanyDto();
            $dto->company->fullName = $director->organization->fullName ?? null;
            $dto->company->inn = $director->organization->inn ?? null;
        }
        return $dto;
    }
}
