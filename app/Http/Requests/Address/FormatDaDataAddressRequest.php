<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property-read string $originString - исходная строка адреса
 * @property-read array  $data         - объект адреса dadata в виде массива
 */
class FormatDaDataAddressRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'originString' => ['required', 'string'],
            'data' => ['nullable', 'array'],
        ];
    }
}
