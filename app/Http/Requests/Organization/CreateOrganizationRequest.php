<?php

namespace App\Http\Requests\Organization;

use App\Enums\FounderTypeEnum;
use App\Helper\Address\AddressHelper;
use App\Helper\Helper;
use App\Http\Dto\Address\AddressDto;
use App\Http\Dto\Entity\EntityAccountantDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Repository\Organization\Dto\OrganizationDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
 * @property-read   array|null   $addressData
 * @property-read   string|null  $contactEmail
 * @property-read   string|null  $contactPhone
 * @property-read   string|null  $bankName
 * @property-read   string|null  $bankBik
 * @property-read   string|null  $bankAccountNumber
 * @property-read   string|null  $bankCorrespondentAccount
 * @property-read   array|null   $director
 * @property-read   array|null   $accountant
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
            'addressData' => ['nullable', 'array'],
            'contactEmail' => ['nullable', 'string'],
            'contactPhone' => ['nullable', 'string'],
            'bankName' => ['nullable', 'string'],
            'bankBik' => ['nullable', 'string'],
            'bankAccountNumber' => ['nullable', 'string'],
            'bankCorrespondentAccount' => ['nullable', 'string'],
            'director' => ['nullable', 'array'],
            'director.position' => ['nullable', 'string'],
            'director.powerDocument' => ['nullable', 'string'],
            'director.type' => ['nullable', 'string', Rule::in(FounderTypeEnum::plain())],
            'director.person' => ['nullable', 'array'],
            'director.person.firstName' => ['nullable', 'string'],
            'director.person.lastName' => ['nullable', 'string'],
            'director.person.middleName' => ['nullable', 'string'],
            'director.person.inn' => ['nullable', 'string'],
            'accountant.firstName' => ['nullable', 'string'],
            'accountant.lastName' => ['nullable', 'string'],
            'accountant.middleName' => ['nullable', 'string'],
            'accountant.position' => ['nullable', 'string'],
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
        $dto->addressData = $this->toAddressDto();
        $dto->contactEmail = $this->contactEmail;
        $dto->contactPhone = Helper::preparePhone($this->contactPhone);
        $dto->bankName = $this->bankName;
        $dto->bankBik = $this->bankBik;
        $dto->bankAccountNumber = $this->bankAccountNumber;
        $dto->bankCorrespondentAccount = $this->bankCorrespondentAccount;
        $dto->director = $this->director
            ? (new Hydrator())->create(EntityDirectorDto::class, $this->director)
            : null;
        $dto->accountant = new EntityAccountantDto();
        $dto->accountant->firstName = $this->accountant['firstName'] ?? null;
        $dto->accountant->lastName = $this->accountant['lastName'] ?? null;
        $dto->accountant->middleName = $this->accountant['middleName'] ?? null;
        $dto->accountant->position = $this->accountant['position'] ?? null;
        return $dto;
    }

    public function toAddressDto(): AddressDto
    {
        $dto = new AddressDto();
        $dto->id = $this->addressData['id'] ?? null;
        $dto->region = $this->addressData['region'] ?? null;
        $dto->district = $this->addressData['district'] ?? null;
        $dto->postcode = $this->addressData['postcode'] ?? null;
        $dto->city = $this->addressData['city'] ?? null;
        $dto->street = $this->addressData['street'] ?? null;
        $dto->building = $this->addressData['building'] ?? null;
        $dto->frame = $this->addressData['frame'] ?? null;
        $dto->room = $this->addressData['room'] ?? null;

        if (!$dto->isEmpty()) {
            return $dto;
        }
        return AddressHelper::parse($this->address);
    }
}
