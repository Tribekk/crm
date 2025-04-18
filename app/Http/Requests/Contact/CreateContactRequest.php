<?php

namespace App\Http\Requests\Contact;

use App\Helper\FormatterHelper;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Http\Dto\Person\PersonDto;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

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
            'entity.inn' => ['nullable', 'string'],
            'entity.kpp' => ['nullable', 'string'],
            'entity.ogrn' => ['nullable', 'string'],
            'entity.address' => ['nullable', 'string'],
            'entity.short_name' => ['nullable', 'string'],
            'entity.full_name' => ['nullable', 'string'],
            'entity.registration_date' => ['nullable', 'string'],
            'entity.contact_phone' => ['nullable', 'string'],
            'entity.contact_email' => ['nullable', 'string'],
            'entity.bank_name' => ['nullable', 'string'],
            'entity.bank_bik' => ['nullable', 'string'],
            'entity.bank_account_number' => ['nullable', 'string'],
            'entity.bank_correspondent_account' => ['nullable', 'string'],
            'entity.director' => ['nullable', 'array'],
            'entity.director.first_name' => ['nullable', 'string'],
            'entity.director.last_name' => ['nullable', 'string'],
            'entity.director.middle_name' => ['nullable', 'string'],
            'entity.director.position' => ['nullable', 'string'],
            'entity.director.power_document' => ['nullable', 'string'],
            'entity.founders' => ['nullable', 'array'],
            'entity.founders.*.first_name' => ['nullable', 'string'],
            'entity.founders.*.last_name' => ['nullable', 'string'],
            'entity.founders.*.middle_name' => ['nullable', 'string'],
            'entity.founders.*.inn' => ['nullable', 'string'],
            'entity.founders.*.document_series' => ['nullable', 'string'],
            'entity.founders.*.document_number' => ['nullable', 'string'],
            'entity.founders.*.document_code' => ['nullable', 'string'],
            'entity.founders.*.document_issued' => ['nullable', 'string'],
            'entity.founders.*.document_date' => ['nullable', 'string'],
            'entity.founders.*.share' => ['nullable', 'numeric'],
            'entity.founders.*.removable' => ['nullable', 'boolean'],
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
        $dto->inn = $this->entity['inn'];
        $dto->kpp = $this->entity['kpp'];
        $dto->ogrn = $this->entity['ogrn'];
        $dto->address = $this->entity['address'];
        $dto->shortName = $this->entity['short_name'];
        $dto->fullName = $this->entity['full_name'] ?? $this->entity['short_name'];
        $dto->registrationDate = $this->entity['registration_date'];
        $dto->contactPhone = $this->entity['contact_phone'];
        $dto->contactEmail = $this->entity['contact_email'];
        $dto->bankName = $this->entity['bank_name'] ?? null;
        $dto->bankBik = $this->entity['bank_bik'] ?? null;
        $dto->bankAccountNumber = $this->entity['bank_account_number'] ?? null;
        $dto->bankCorrespondentAccount = $this->entity['bank_correspondent_account'] ?? null;
        $dto->director = $this->toEntityDirectorDto();
        $dto->founders = $this->toFounderDtoCollection();
        return $dto;
    }

    public function toPersonDto(): PersonDto
    {
        $dto = new PersonDto();
        $dto->birthDate = $this->person['birth_date'] ? Carbon::parse($this->person['birth_date']) : null;
        $dto->address = $this->person['address'];
        $fio = FormatterHelper::getFioClient($this->fio ?? null);
        $dto->lastName = $fio['lastName'];
        $dto->firstName = $fio['firstName'];
        $dto->middleName = $fio['middleName'];
        return $dto;
    }

    private function toEntityDirectorDto(): EntityDirectorDto
    {
        $director = new EntityDirectorDto();
        $director->firstName = $this->entity['director']['first_name'] ?? null;
        $director->lastName = $this->entity['director']['last_name'] ?? null;
        $director->middleName = $this->entity['director']['middle_name'] ?? null;
        $director->position = $this->entity['director']['position'] ?? null;
        $director->powerDocument = $this->entity['director']['power_document'] ?? null;
        return $director;
    }

    private function toFounderDtoCollection(): Collection
    {
        $founders = new Collection();
        foreach (($this->entity['founders'] ?? []) as $founder) {
            $founderDto = new EntityFounderDto();
            $founderDto->lastName = $founder['last_name'];
            $founderDto->firstName = $founder['first_name'];
            $founderDto->middleName = $founder['middle_name'];
            $founderDto->inn = $founder['inn'];
            $founderDto->documentSeries = $founder['document_series'];
            $founderDto->documentNumber = $founder['document_number'];
            $founderDto->documentCode = $founder['document_code'];
            $founderDto->documentIssued = $founder['document_issued'];
            $founderDto->documentDate = $founder['document_date'];
            $founderDto->share = $founder['share'];
            $founderDto->removable = $founder['removable'] ?? false;
            $founders->push($founderDto);
        }
        return $founders;
    }
}
