<?php

namespace App\Http\Requests\TaskTypes;

use App\Http\Dto\TaskTypes\UpdateTaskTypeDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskTypeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
        ];
    }

    public function toUpdateTaskTypeDto(): UpdateTaskTypeDto
    {
        return (new Hydrator())->create(UpdateTaskTypeDto::class, $this->all());
    }
}
