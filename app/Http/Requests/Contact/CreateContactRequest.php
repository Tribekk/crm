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
