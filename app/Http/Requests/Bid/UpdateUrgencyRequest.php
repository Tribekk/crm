<?php

namespace App\Http\Requests\Bid;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUrgencyRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'urgencyLevel' => ['required', 'string'],
        ];
    }
}
