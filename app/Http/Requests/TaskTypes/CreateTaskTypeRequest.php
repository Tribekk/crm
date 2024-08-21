<?php

namespace App\Http\Requests\TaskTypes;

use App\Http\Dto\TaskTypes\CreateTaskTypeDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;

class CreateTaskTypeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
        ];
    }

    public function toCreateTaskTypeDto(): CreateTaskTypeDto
    {
        return (new Hydrator())->create(CreateTaskTypeDto::class, $this->all());
    }
}
