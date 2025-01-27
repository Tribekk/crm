<?php

namespace App\Http\Requests\Organization;

use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Repository\Entity\Dto\EntityDirectorDto;
use App\Repository\Entity\Dto\EntityDto;
use App\Repository\Organization\Dto\OrganizationDto;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateOrganizationRequest
 *
 * @property-read   string      $title
 * @property-read   string      $fullName
 * @property-read   string|null $shortName
 * @property-read   string      $inn
 * @property-read   string|null $kpp
 * @property-read   string      $ogrn
 * @property-read   string|null $address
 * @property-read   string|null $bankName
 * @property-read   string|null $bankBik
 * @property-read   string|null $bankAccountNumber
 * @property-read   string|null $bankCorrespondentAccount
 * @property-read   string|null $directorFirstName
 * @property-read   string|null $directorLastName
 * @property-read   string|null $directorMiddleName
 * @property-read   string|null $directorInn
 * @property-read   string|null $directorPosition
 * @property-read   string|null $directorPowerDocument
 * @property-read   string|null $accountantFirstName
 * @property-read   string|null $accountantLastName
 * @property-read   string|null $accountantMiddleName
 * @property-read   string|null $accountantPosition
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
            'title' => ['sometimes', 'string'],
            'fullName' => ['sometimes', 'string'],
            'shortName' => ['sometimes', 'string'],
            'inn' => ['sometimes', 'string', new InnRule()],
            'kpp' => ['sometimes', 'string'],
            'ogrn' => ['sometimes', 'string', new OgrnRule()],
            'address' => ['sometimes', 'string'],
            'bankName' => ['sometimes', 'string'],
            'bankBik' => ['sometimes', 'string'],
            'bankAccountNumber' => ['sometimes', 'string'],
            'bankCorrespondentAccount' => ['sometimes', 'string'],
            'directorFirstName' => ['sometimes', 'string'],
            'directorLastName' => ['sometimes', 'string'],
            'directorMiddleName' => ['sometimes', 'string'],
            'directorInn' => ['sometimes', 'string'],
            'directorPosition' => ['sometimes', 'string'],
            'directorPowerDocument' => ['sometimes', 'string'],
            'accountantFirstName' => ['nullable', 'string'],
            'accountantLastName' => ['nullable', 'string'],
            'accountantMiddleName' => ['nullable', 'string'],
            'accountantPosition' => ['nullable', 'string'],
        ];
    }
}
