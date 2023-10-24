<?php

namespace App\Http\Requests\Bid;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class InnRequest
 *
 * @property-read string $purchase Номер закупки
 *
 * @package App\Http\Requests
 */
class PurchaseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'purchase' => ['required','string'],
        ];
    }

}
