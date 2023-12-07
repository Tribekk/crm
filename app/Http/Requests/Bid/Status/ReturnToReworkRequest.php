<?php

namespace App\Http\Requests\Bid\Status;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BidListRequest
 *
 * @property-read string $comment   Комментарий банка
 */
class ReturnToReworkRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'comment' => ['required', 'string'],
        ];
    }

}
