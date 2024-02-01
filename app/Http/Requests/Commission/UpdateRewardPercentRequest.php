<?php

declare(strict_types=1);

namespace App\Http\Requests\Commission;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateRewardPercentRequest
 *
 * @property-read float $value
 *
 * @package App\Http\Requests\Commission
 */
class UpdateRewardPercentRequest extends FormRequest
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
            'value' => ['required', 'numeric', 'min:0', 'max:50'],
        ];
    }
}
