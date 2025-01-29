<?php

namespace App\Http\Requests\Agent;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property-read string           $string
 * @property-read User             $user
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
