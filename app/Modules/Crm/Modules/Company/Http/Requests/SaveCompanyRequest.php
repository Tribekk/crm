<?php

namespace App\Modules\Crm\Modules\Company\Http\Requests;

use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Modules\Crm\Modules\Company\Dto\SaveCompanyDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class SaveCompanyRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'inn' => ['required', 'string', new InnRule()],
            'ogrn' => ['required', 'string', new OgrnRule()],
            'fullName' => ['required', 'string'],
            'contactPhone' => ['nullable', 'string'],
            'contactEmail' => ['nullable', 'string', 'email'],
            'contactSite' => ['nullable', 'string'],
            'contacts.*.id' => ['nullable', 'string'],
            'contacts.*.fio' => ['nullable', 'string'],
            'contacts.*.phones.*.value' => ['nullable', 'string'],
            'contacts.*.emails.*.value' => ['nullable', 'string', 'email'],
            'contacts.*.position' => ['nullable', 'string'],
            'warnings' => ['sometimes', 'array'],
            'tags' => ['sometimes', 'array'],
            'responsibleUserId' => ['required', 'string'],
        ];
    }

    public function toSaveCompanyDto(): SaveCompanyDto
    {
        $dto = (new Hydrator())->create(SaveCompanyDto::class, $this->all());
        $dto->currentUserId = Auth::user()->id;
        return $dto;
    }
}
