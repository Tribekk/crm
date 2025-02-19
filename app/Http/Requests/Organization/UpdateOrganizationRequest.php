<?php

namespace App\Http\Requests\Organization;

use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;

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
}
