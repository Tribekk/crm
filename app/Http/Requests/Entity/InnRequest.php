<?php

namespace App\Http\Requests\Entity;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class InnRequest
 *
 * @property-read string $inn ИНН
 *
 * @package App\Http\Requests\Entity
 */
class InnRequest extends FormRequest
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
            'inn' => ['required','string','regex:/^([\d]{10})$|^([\d]{12})$/i'],
        ];
    }
    
}
