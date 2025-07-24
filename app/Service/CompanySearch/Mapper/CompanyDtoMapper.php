<?php

namespace App\Service\CompanySearch\Mapper;

use App\Enums\CompanySourceEnum;
use App\Models\Entity\EntityFounder;
use App\Modules\Crm\Models\CrmCompany;
use App\Service\CompanySearch\Dto\CompanyDto;
use App\Service\CompanySearch\Dto\DirectorDto;
use App\Source\EgrulItsoftRu\Dto\CompanyDto as EgrulCompanyDto;
use App\Source\EgrulItsoftRu\Dto\DirectorDto\DirectorDto as EgrulDirectorDto;
use App\Source\EgrulItsoftRu\Dto\FounderDto\FounderDto as EgrulFounderDto;
use Illuminate\Support\Collection;

class CompanyDtoMapper
{
    /**
     * @param CrmCompany $company
     *
     * @return CompanyDto
     */
    public static function byModel(CrmCompany $company): CompanyDto
    {
        $dto = new CompanyDto();
        $dto->source = CompanySourceEnum::CRM_COMPANY;
        $dto->id = $company->id;
        $dto->inn = $company->inn;
        $dto->ogrn = $company->ogrn ?? null;
        $dto->kpp = $company->entity->kpp ?? null;
        $dto->shortName = $company->entity->short_name ?? null;
        $dto->fullName = $company->entity->full_name ?? null;
        $dto->address = $company->entity->address ?? null;
        $dto->addressData = $company->entity->addressData
            ? AddressDtoMapper::byModel($company->entity->addressData)
            : AddressDtoMapper::byString($company->entity->address ?? null);
        $dto->contactPhone = $company->entity->contact_phone ?? null;
        $dto->contactEmail = $company->entity->contact_email ?? null;
        $dto->registrationDate = $company->entity->registration_date ?? null;
        $dto->director = $company->entity->director
            ? DirectorDtoMapper::byModel($company->entity->director)
            : null;
        $dto->founders = new Collection();
        /** @var EntityFounder $founder */
        foreach ($company->entity->actualFounders as $founder) {
            $dto->founders->push(FounderDtoMapper::byModel($founder));
        }
        return $dto;
    }

    /**
     * @param EgrulCompanyDto $company
     *
     * @return CompanyDto
     */
    public static function byEgrul(EgrulCompanyDto $company): CompanyDto
    {
        $dto = new CompanyDto();
        $dto->source = CompanySourceEnum::EGRUL;
        $dto->id = $company->inn;
        $dto->inn = $company->inn;
        $dto->ogrn = $company->ogrn;
        $dto->kpp = $company->kpp;
        $dto->shortName = $company->shortName;
        $dto->fullName = $company->fullName;
        $dto->address = $company->address;
        $dto->addressData = AddressDtoMapper::byString($dto->address ?? null);
        $dto->contactPhone = $company->contactPhone;
        $dto->contactEmail = $company->contactEmail;
        $dto->registrationDate = $company->registrationDate;

        $dto->director = new DirectorDto();
        if ($company->directors->isNotEmpty()) {
            /** @var EgrulDirectorDto $director */
            $director = $company->directors->first();
            $dto->director = DirectorDtoMapper::byEgrul($director);
        }

        $dto->founders = $company->founders->map(function (EgrulFounderDto $egrulFounderDto) {
            return FounderDtoMapper::byEgrul($egrulFounderDto);
        });

        return $dto;
    }
}
