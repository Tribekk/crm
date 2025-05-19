<?php

namespace App\Http\Requests\Position;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePositionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string'],
            'is_manager' => ['nullable', 'boolean'],
            'is_analyst' => ['nullable', 'boolean'],
            'is_curator' => ['nullable', 'boolean'],
            'is_analyst_bo' => ['nullable', 'boolean'],
            'is_curator_bo' => ['nullable', 'boolean'],
        ];
    }
}
