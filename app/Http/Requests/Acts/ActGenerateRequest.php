<?php

declare(strict_types=1);

namespace App\Http\Requests\Acts;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ActGenerateRequest
 *
 * @package App\Http\Requests\Acts
 */
class ActGenerateRequest extends FormRequest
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
            'start' => 'required|date',
            'end'   => 'required|date',
        ];
    
    }

}
