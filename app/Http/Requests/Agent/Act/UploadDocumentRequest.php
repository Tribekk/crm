<?php

namespace App\Http\Requests\Agent\Act;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UploadDocumentRequest
 *
 * @package App\Http\Requests\Agent\Act
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UploadDocumentRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'files' => ['sometimes', 'array'],
            'files.*' => ['required', 'file', 'max:20000'],
        ];
    }
}
