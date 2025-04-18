<?php

namespace App\Http\Requests\Contact;

use App\Helper\FormatterHelper;
use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Dto\Person\PersonDto;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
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
        $dto->inn = $this->entity['inn'];
        $dto->kpp = $this->entity['kpp'];
        $dto->ogrn = $this->entity['ogrn'];
        $dto->address = $this->entity['address'];
        $dto->shortName = $this->entity['short_name'];
        $dto->fullName = $this->entity['short_name'];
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
}
