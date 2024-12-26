<?php

namespace App\Http\Requests\Department;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string'],
            'leaderId' => ['nullable', 'string'],
            'curators' => ['nullable', 'array'],
        ];
    }
}
