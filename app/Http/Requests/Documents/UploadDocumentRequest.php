<?php

namespace App\Http\Requests\Documents;

use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\FileBag;

/**
 * @property-read FileBag $files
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
