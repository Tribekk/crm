<?php

namespace App\Http\Requests\Organization;

use App\Enums\FounderTypeEnum;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use Illuminate\Validation\Rule;

/**
 * Class UpdateOrganizationRequest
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
 * @property-read   array|null   $director
 * @property-read   array|null   $accountant
 *
 * @package App\Http\Requests\Organization
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateOrganizationRequest extends CreateOrganizationRequest
{
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string'],
            'fullName' => ['nullable', 'string'],
            'shortName' => ['nullable', 'string'],
            'inn' => ['nullable', 'string', new InnRule()],
            'kpp' => ['nullable', 'string'],
            'ogrn' => ['nullable', 'string', new OgrnRule()],
            'vat' => ['nullable', 'numeric'],
            'address' => ['nullable', 'string'],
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
}
