<?php

namespace App\Http\Requests\Contact;

use App\Http\Dto\Contact\ContactDto;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Class CreateContactRequest
 *
 * @property-read   string|null $fio
 * @property-read   string|null $phone
 * @property-read   string|null $email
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
        return $dto;
    }
}
