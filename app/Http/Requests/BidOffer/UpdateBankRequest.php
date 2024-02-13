<?php

declare(strict_types=1);

namespace App\Http\Requests\BidOffer;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateBankRequest
 *
 * @property-read string $bank
 *
 * @package App\Http\Requests\Commission
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateBankRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'bank' => ['required', 'string'],
        ];
    }
}
