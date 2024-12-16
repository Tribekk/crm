<?php

namespace App\Http\Requests\Department;

use App\Http\Dto\Department\UpdateDepartmentDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string'],
            'leaderId' => ['nullable', 'string'],
        ];
    }

    public function toUpdateDepartmentDto(): UpdateDepartmentDto
    {
        return (new Hydrator())->create(UpdateDepartmentDto::class, $this->all());
    }
}
