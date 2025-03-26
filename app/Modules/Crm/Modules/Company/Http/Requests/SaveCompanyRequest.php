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
            'contacts.*.phone' => ['nullable', 'string'],
            'contacts.*.email' => ['nullable', 'string', 'email'],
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
