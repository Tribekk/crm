<?php

namespace App\Http\Requests\Organization;

use App\Helper\Helper;
use App\Http\Dto\Entity\EntityAccountantDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Repository\Organization\Dto\OrganizationDto;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CreateOrganizationRequest
 *
 * @property-read   string       $title
 * @property-read   string       $fullName
 * @property-read   string|null  $shortName
 * @property-read   string       $inn
 * @property-read   string|null  $kpp
 * @property-read   string       $ogrn
 * @property-read   integer|null $vat
 * @property-read   string|null  $address
 * @property-read   string|null  $contactEmail
 * @property-read   string|null  $contactPhone
 * @property-read   string|null  $bankName
 * @property-read   string|null  $bankBik
 * @property-read   string|null  $bankAccountNumber
 * @property-read   string|null  $bankCorrespondentAccount
 * @property-read   string|null  $directorFirstName
 * @property-read   string|null  $directorLastName
 * @property-read   string|null  $directorMiddleName
 * @property-read   string|null  $directorInn
 * @property-read   string|null  $directorPosition
 * @property-read   string|null  $directorPowerDocument
 * @property-read   string|null  $accountantFirstName
 * @property-read   string|null  $accountantLastName
 * @property-read   string|null  $accountantMiddleName
 * @property-read   string|null  $accountantPosition
 *
 * @package App\Http\Requests\Organization
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateOrganizationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'fullName' => ['required', 'string'],
            'shortName' => ['nullable', 'string'],
            'inn' => ['required', 'string', new InnRule()],
            'kpp' => ['nullable', 'string'],
            'ogrn' => ['required', 'string', new OgrnRule()],
            'vat' => ['nullable', 'numeric'],
            'address' => ['nullable', 'string'],
            'contactEmail' => ['nullable', 'string'],
            'contactPhone' => ['nullable', 'string'],
            'bankName' => ['nullable', 'string'],
            'bankBik' => ['nullable', 'string'],
            'bankAccountNumber' => ['nullable', 'string'],
            'bankCorrespondentAccount' => ['nullable', 'string'],
            'directorFirstName' => ['nullable', 'string'],
            'directorLastName' => ['nullable', 'string'],
            'directorMiddleName' => ['nullable', 'string'],
            'directorInn' => ['nullable', 'string'],
            'directorPosition' => ['nullable', 'string'],
            'directorPowerDocument' => ['nullable', 'string'],
            'accountantFirstName' => ['nullable', 'string'],
            'accountantLastName' => ['nullable', 'string'],
            'accountantMiddleName' => ['nullable', 'string'],
            'accountantPosition' => ['nullable', 'string'],
            'profileTypes' => ['nullable', 'array'],
        ];
    }

    public function toOrganizationDto(): OrganizationDto
    {
        $dto = new OrganizationDto();
        $dto->title = $this->title;
        $dto->inn = $this->inn;
        $dto->ogrn = $this->ogrn;
        $dto->vat = $this->vat ?? 0;
        $dto->profileTypes = $this->profileTypes ?? [];
        return $dto;
    }

    public function toEntityDto(): EntityDto
    {
        $dto = new EntityDto();
        $dto->inn = $this->inn;
        $dto->kpp = $this->kpp;
        $dto->ogrn = $this->ogrn;
        $dto->fullName = $this->fullName;
        $dto->shortName = $this->shortName;
        $dto->address = $this->address;
        $dto->contactEmail = $this->contactEmail;
        $dto->contactPhone = Helper::preparePhone($this->contactPhone);
        $dto->bankName = $this->bankName;
        $dto->bankBik = $this->bankBik;
        $dto->bankAccountNumber = $this->bankAccountNumber;
        $dto->bankCorrespondentAccount = $this->bankCorrespondentAccount;
        $dto->director = new EntityDirectorDto();
        $dto->director->firstName = $this->directorFirstName;
        $dto->director->lastName = $this->directorLastName;
        $dto->director->middleName = $this->directorMiddleName;
        $dto->director->inn = $this->directorInn;
        $dto->director->position = $this->directorPosition;
        $dto->director->powerDocument = $this->directorPowerDocument;
        $dto->accountant = new EntityAccountantDto();
        $dto->accountant->firstName = $this->accountantFirstName;
        $dto->accountant->lastName = $this->accountantLastName;
        $dto->accountant->middleName = $this->accountantMiddleName;
        $dto->accountant->position = $this->accountantPosition;
        return $dto;
    }
}
