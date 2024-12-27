<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class AddYearProductionRateRequest
 *
 * @package App\Http\Requests\User
 *
 * @property-read string $id
 * @property-read int    $value
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateProductionRateRequest extends FormRequest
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
            'id' => 'required|string',
            'value' => 'required|numeric',
        ];
    }
}
