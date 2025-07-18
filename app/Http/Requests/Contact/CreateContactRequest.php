<?php

namespace App\Http\Requests\Contact;

use App\Enums\FounderTypeEnum;
use App\Helper\FormatterHelper;
use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Http\Dto\Person\PersonDto;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Models\User;
use Carbon\Carbon;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Class CreateContactRequest
 *
 * @property-read   string|null $fio
 * @property-read   string|null $phone
 * @property-read   string|null $email
 * @property-read   array       $entity
 * @property-read   array       $person
 *
 * @package App\Http\Requests\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateContactRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'fio' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
            'email' => ['nullable', 'string'],
            'position' => ['nullable', 'string'],
            'entity' => ['required', 'array'],
            'entity.inn' => ['nullable', 'string', new InnRule()],
            'entity.ogrn' => ['nullable', 'string', new OgrnRule()],
            'entity.fullName' => ['nullable', 'string'],
            'entity.address' => ['nullable', 'string'],
            'entity.registrationDate' => ['nullable', 'string'],
            'entity.contactPhone' => ['nullable', 'string'],
            'entity.contactEmail' => ['nullable', 'string'],
            'entity.bankBik' => ['nullable', 'string'],
            'entity.bankAccountNumber' => ['nullable', 'string'],
            'entity.bankName' => ['nullable', 'string'],
            'entity.bankCorrespondentAccount' => ['nullable', 'string'],
            'entity.director' => ['nullable', 'array'],
            'entity.director.position' => ['nullable', 'string'],
            'entity.director.powerDocument' => ['nullable', 'string'],
            'entity.director.type' => ['nullable', 'string', Rule::in(FounderTypeEnum::plain())],
            'entity.director.person' => ['nullable', 'array'],
            'entity.director.person.firstName' => ['nullable', 'string'],
            'entity.director.person.lastName' => ['nullable', 'string'],
            'entity.director.person.middleName' => ['nullable', 'string'],
            'entity.director.company' => ['nullable', 'array'],
            'entity.director.company.fullName' => ['nullable', 'string'],
            'entity.director.company.inn' => ['nullable', 'string'],
            'entity.contacts' => ['nullable', 'array'],
            'entity.contacts.*.id' => ['nullable', 'string'],
            'entity.contacts.*.fio' => ['nullable', 'string'],
            'entity.contacts.*.phone' => ['nullable', 'string'],
            'entity.contacts.*.email' => ['nullable', 'string'],
            'entity.founders' => ['nullable', 'array'],
            'entity.founders.*.share' => ['nullable', 'numeric'],
            'entity.founders.*.removable' => ['nullable', 'boolean'],
            'entity.founders.*.type' => ['nullable', 'string', Rule::in(FounderTypeEnum::plain())],
            'entity.founders.*.person' => ['nullable', 'array'],
            'entity.founders.*.person.lastName' => ['nullable', 'string'],
            'entity.founders.*.person.firstName' => ['nullable', 'string'],
            'entity.founders.*.person.middleName' => ['nullable', 'string'],
            'entity.founders.*.person.inn' => ['nullable', 'string'],
            'entity.founders.*.person.documentSeries' => ['nullable', 'string'],
            'entity.founders.*.person.documentNumber' => ['nullable', 'string'],
            'entity.founders.*.person.documentCode' => ['nullable', 'string'],
            'entity.founders.*.person.documentIssued' => ['nullable', 'string'],
            'entity.founders.*.person.documentDate' => ['nullable', 'string'],
            'entity.founders.*.person.birthDate' => ['nullable', 'string'],
            'entity.founders.*.company' => ['nullable', 'array'],
            'entity.founders.*.company.fullName' => ['nullable', 'string'],
            'entity.founders.*.company.inn' => ['nullable', 'string'],
            'entity.founders.*.company.country' => ['nullable', 'string'],
            'entity.founders.*.company.oksm' => ['nullable', 'string'],
            'entity.founders.*.company.registrationCode' => ['nullable', 'string'],
            'entity.founders.*.company.registrationAgency' => ['nullable', 'string'],
            'entity.founders.*.company.address' => ['nullable', 'string'],
            'person' => ['required', 'array'],
            'person.address' => ['nullable', 'string'],
            'person.birth_date' => ['nullable', 'string'],
        ];
    }

    public function toContactDto(): ContactDto
    {
        /** @var User $user */
        $owner = Auth::user();
        $dto = new ContactDto();
        $dto->id = $this->id ?? null;
        $dto->fio = $this->fio ?? null;
        $dto->phone = $this->phone ?? null;
        $dto->email = $this->email ?? null;
        $dto->ownerId = $owner->id;
        $dto->position = $this->position ?? null;
        return $dto;
    }

    public function toEntityDto(): EntityDto
    {
        $dto = new EntityDto();
        $dto->inn = $this->entity['inn'] ?? null;
        $dto->ogrn = $this->entity['ogrn'] ?? null;
        $dto->kpp = $this->entity['kpp'] ?? null;
        $dto->shortName = $this->entity['short_name'] ?? null;
        $dto->fullName = $this->entity['short_name'] ?? null;
        $dto->address = $this->entity['address'] ?? null;
        $dto->registrationDate = $this->entity['registrationDate'] ?? null;
        $dto->contactEmail = $this->entity['contactEmail'] ?? null;
        $dto->contactPhone = Helper::preparePhone($this->entity['contactPhone'] ?? null);
        $dto->bankBik = $this->entity['bankBik'] ?? null;
        $dto->bankCorrespondentAccount = $this->entity['bankCorrespondentAccount'] ?? null;
        $dto->bankAccountNumber = $this->entity['bankAccountNumber'] ?? null;
        $dto->bankName = $this->entity['bankName'] ?? null;
        $dto->director = $this->entity['director']
            ? (new Hydrator())->create(EntityDirectorDto::class, $this->entity['director'])
            : null;
        $dto->founders = collect($this->entity['founders'] ?? [])->map(function ($founder) {
            return (new Hydrator())->create(EntityFounderDto::class, $founder);
        });

        return $dto;
    }

    public function toPersonDto(): PersonDto
    {
        $dto = new PersonDto();
        $dto->birthDate = ($this->person['birth_date'] ?? null) ? Carbon::parse($this->person['birth_date']) : null;
        $dto->address = $this->person['address'] ?? null;
        $fio = FormatterHelper::getFioClient($this->fio ?? null);
        $dto->lastName = $fio['lastName'];
        $dto->firstName = $fio['firstName'];
        $dto->middleName = $fio['middleName'];
        return $dto;
    }
}
