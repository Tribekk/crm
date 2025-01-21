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
 * @property-read   string|null $directorPowerDocumentName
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
            'title' => ['required', 'string'],
            'fullName' => ['required', 'string'],
            'shortName' => ['nullable', 'string'],
            'inn' => ['required', 'string', new InnRule()],
            'ogrn' => ['required', 'string', new OgrnRule()],
            'address' => ['sometimes', 'string'],
            'bankName' => ['nullable', 'string'],
            'bankBik' => ['nullable', 'string'],
            'bankAccountNumber' => ['nullable', 'string'],
            'bankCorrespondentAccount' => ['nullable', 'string'],
            'directorFirstName' => ['nullable', 'string'],
            'directorLastName' => ['nullable', 'string'],
            'directorMiddleName' => ['nullable', 'string'],
            'directorInn' => ['nullable', 'string'],
            'directorPosition' => ['nullable', 'string'],
            'directorPowerDocumentName' => ['nullable', 'string'],
        ];
    }
}
