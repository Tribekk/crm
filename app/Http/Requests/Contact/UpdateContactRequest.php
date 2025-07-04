<?php

namespace App\Http\Requests\Contact;

use App\Helper\FormatterHelper;
use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Http\Dto\Person\PersonDto;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Class CreateContactRequest
 *
 * @property-read   string|null $position
 * @property-read   string|null $last_name
 * @property-read   string|null $first_name
 * @property-read   string|null $middle_name
 * @property-read   string|null $birth_date
 * @property-read   array       $entity
 *
 * @package App\Http\Requests\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateContactRequest extends CreateContactRequest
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
        $dto->inn = $this->entity['inn'] ?? null;
        $dto->kpp = $this->entity['kpp'] ?? null;
        $dto->ogrn = $this->entity['ogrn'] ?? null;
        $dto->address = $this->entity['address'] ?? null;
        $dto->shortName = $this->entity['short_name'] ?? null;
        $dto->fullName = $this->entity['full_name'] ?? $this->entity['short_name'] ?? null;
        $dto->registrationDate = $this->entity['registration_date'] ?? null;
        $dto->contactPhone = $this->entity['contact_phone'] ?? null;
        $dto->contactEmail = $this->entity['contact_email'] ?? null;
        $dto->bankName = $this->entity['bank_name'] ?? null;
        $dto->bankBik = $this->entity['bank_bik'] ?? null;
        $dto->bankAccountNumber = $this->entity['bank_account_number'] ?? null;
        $dto->bankCorrespondentAccount = $this->entity['bank_correspondent_account'] ?? null;
        $dto->director = $this->toEntityDirectorDto();
        $dto->founders = $this->toFounderDtoCollection();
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
            $founderDto->lastName = $founder['last_name'] ?? null;
            $founderDto->firstName = $founder['first_name'] ?? null;
            $founderDto->middleName = $founder['middle_name'] ?? null;
            $founderDto->inn = $founder['inn'] ?? null;
            $founderDto->documentSeries = $founder['document_series'] ?? null;
            $founderDto->documentNumber = $founder['document_number'] ?? null;
            $founderDto->documentCode = $founder['document_code'] ?? null;
            $founderDto->documentIssued = $founder['document_issued'] ?? null;
            $founderDto->documentDate = Helper::prepareDate($founder['document_date'] ?? null);
            $founderDto->share = $founder['share'] ?? null;
            $founderDto->removable = $founder['removable'] ?? false;
            $founders->push($founderDto);
        }
        return $founders;
    }
}
