<?php

namespace App\Http\Requests\Bid\Status;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ClientDeclineRequest
 *
 * @property-read string $reason   Причина отказа клиента
 */
class ClientDeclineRequest extends FormRequest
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
