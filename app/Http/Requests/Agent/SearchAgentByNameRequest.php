<?php

namespace App\Http\Requests\Agent;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property-read string           $string
 * @property-read \App\Models\User $user
 */
class SearchAgentByNameRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'string' => ['sometimes'],
            'user' => ['required'],
        ];
    }
    
    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge(
            [
                'user' => auth()->user(),
            ]
        );
    }
    
}