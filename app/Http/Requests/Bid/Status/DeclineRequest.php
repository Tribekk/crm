<?php

namespace App\Http\Requests\Bid\Status;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class DeclineRequest
 *
 * @property-read string $reason   Причина отказа банка
 */
class DeclineRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'reason' => ['required', 'string'],
        ];
    }

}
