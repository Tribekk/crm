<?php

namespace App\Http\Requests\Position;

use App\Http\Dto\Position\CreatePositionDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;

class CreatePositionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'is_manager' => ['boolean'],
            'is_analyst' => ['boolean'],
            'is_curator' => ['boolean'],
            'is_analyst_bo' => ['boolean'],
            'is_curator_bo' => ['boolean'],
        ];
    }

    public function toCreatePositionDto(): CreatePositionDto
    {
        return (new Hydrator())->create(CreatePositionDto::class, $this->all());
    }
}
