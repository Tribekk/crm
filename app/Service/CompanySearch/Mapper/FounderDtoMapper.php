<?php

namespace App\Service\CompanySearch\Mapper;

use App\Enums\FounderTypeEnum;
use App\Helper\Helper;
use App\Models\Entity\EntityFounder;
use App\Service\CompanySearch\Dto\FounderCompanyDto;
use App\Service\CompanySearch\Dto\FounderDto;
use App\Service\CompanySearch\Dto\FounderPersonDto;
use App\Source\EgrulItsoftRu\Dto\FounderDto\FounderDto as EgrulFounderDto;

class FounderDtoMapper
{
    /**
     * @param EntityFounder $founder
     *
     * @return FounderDto
     */
    public static function byModel(EntityFounder $founder): FounderDto
    {
        $dto = new FounderDto();
        $dto->share = $founder->share ?? 0.0;
        if ($founder->type() === FounderTypeEnum::PERSON) {
            $dto->person = new FounderPersonDto();
            $dto->person->inn = $founder->person()->inn;
            $dto->person->firstName = $founder->person()->first_name;
            $dto->person->lastName = $founder->person()->last_name;
            $dto->person->middleName = $founder->person()->middle_name;
            $dto->person->documentType = $founder->person()->document_type->value;
            $dto->person->documentSeries = $founder->person()->document_series;
            $dto->person->documentNumber = $founder->person()->document_number;
            $dto->person->documentCode = $founder->person()->document_code;
            $dto->person->documentDate = Helper::prepareDate($founder->person()->document_date);
            $dto->person->documentIssued = $founder->person()->document_issued;
            $dto->person->birthDate = $founder->person()->birth_date;
        } else {
            $dto->type = FounderTypeEnum::COMPANY;
            $dto->company = new FounderCompanyDto();
            $dto->company->inn = $founder->company()->inn;
            $dto->company->fullName = $founder->company()->full_name;
        }
        return $dto;
    }

    public static function byEgrul(EgrulFounderDto $founder): FounderDto
    {
        $dto = new FounderDto();
        $dto->share = $founder->sharePercent ?? 0.0;
        $dto->type = $founder->type;

        if ($founder->type === FounderTypeEnum::PERSON) {
            $dto->person = new FounderPersonDto();
            $dto->person->inn = $founder->person->inn;
            $dto->person->firstName = $founder->person->firstName;
            $dto->person->lastName = $founder->person->lastName;
            $dto->person->middleName = $founder->person->middleName;
        } else {
            $dto->company = new FounderCompanyDto();
            $dto->company->inn = $founder->organization->inn;
            $dto->company->fullName = $founder->organization->fullName;
            $dto->company->regionCode = $founder->organization->regionCode;
            $dto->company->oksm = $founder->organization->oksm;
            $dto->company->country = $founder->organization->country;
            $dto->company->address = $founder->organization->address;
            $dto->company->registrationCode = $founder->organization->registrationCode;
            $dto->company->registrationAgency = $founder->organization->registrationAgency;
        }
        return $dto;
    }
}
