<?php

namespace App\Http\Requests\News;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CreateNewsRequest
 *
 * @property-read string $fio
 *
 * @package App\Http\Requests\News
 * @author  yzen.dev
 */
class CreateNewsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'startAt' => 'required|string|date',
            'endAt' => 'required|string|date',
            /*'title' => 'sometimes|string|max:255',
            'banners' => 'required|array',
            'delay' => 'required|integer',*/
        ];
    }
    
}
