<?php

namespace App\Http\Requests\Department;

use App\Http\Dto\Department\CreateDepartmentDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;

class CreateDepartmentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
        ];
    }

    public function toCreateDepartmentDto(): CreateDepartmentDto
    {
        return (new Hydrator())->create(CreateDepartmentDto::class, $this->all());
    }
}
