<?php

namespace App\Crm\Modules\Company\Http\Requests;

use App\Crm\Modules\Base\Dto\CreateEntityDto;
use App\Crm\Modules\Company\Dto\CreateCompanyDto;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateCompanyRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'fullName' => ['required', 'string'],
            'inn' => ['required', 'string', new InnRule()],
            'ogrn' => ['required', 'string', new OgrnRule()],
            'comments' => ['sometimes', 'array'],
            'warnings' => ['sometimes', 'array'],
            'tags' => ['sometimes', 'array'],
        ];
    }

    public function toCreateEntityDto(): CreateEntityDto
    {
        $dto = new CreateEntityDto();

        $dto->full_name = $this->input('fullName');
        $dto->inn = $this->input('inn');
        $dto->ogrn = $this->input('ogrn');

        return $dto;
    }

    public function toCreateCompanyDto(): CreateCompanyDto
    {
        $dto = new CreateCompanyDto();

        $dto->inn = $this->input('inn');
        $dto->ogrn = $this->input('ogrn');
        $dto->comments = $this->input('comments') ?? [];
        $dto->tags = $this->input('tags') ?? [];
        $dto->warnings = $this->input('warnings') ?? [];

        return $dto;
    }
}
