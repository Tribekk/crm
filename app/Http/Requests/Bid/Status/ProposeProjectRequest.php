<?php

namespace App\Http\Requests\Bid\Status;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BidListRequest
 *
 * @property-read string $comment   Комментарий банка
 */
class ProposeProjectRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'file' => ['required', 'file', 'max:20000'],
            'comment' => ['sometimes', 'string', 'max:191'],
        ];
    }

}
