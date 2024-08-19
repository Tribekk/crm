<?php

namespace App\Http\Requests\User;

use App\Http\Dto\User\AttachToDepartmentDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;

class AttachToDepartmentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'departmentId' => ['required', 'string', 'exists:departments,id'],
        ];
    }

    public function toAttachToDepartmentDto(): AttachToDepartmentDto
    {
        return (new Hydrator())->create(AttachToDepartmentDto::class, $this->all());
    }
}
