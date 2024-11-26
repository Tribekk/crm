<?php

declare(strict_types=1);

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateSettingRequest
 *
 * @property-read string $name
 * @property-read string $value
 *
 * @package App\Http\Requests\Setting
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateSettingRequest extends FormRequest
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
            'name' => 'required|string',
            'value' => "required|string",
        ];
    }
}
