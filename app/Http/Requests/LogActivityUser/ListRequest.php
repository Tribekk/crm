<?php

namespace App\Http\Requests\LogActivityUser;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ListRequest
 *
 * @package App\Http\Requests\LogActivityUser
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ListRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'page' => 'sometimes|int',
            'itemsPerPage' => 'sometimes|int',
            'filter' => 'nullable',
        ];
    }

    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge(
            [
                'user' => auth()->user(),
            ]
        );
    }

}
