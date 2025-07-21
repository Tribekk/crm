<?php

namespace App\Http\Requests\DocumentGenerator;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * Class UpdateDocumentRequest
 *
 * @property-read   UploadedFile $file
 *
 * @package App\Http\Requests\Document
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UploadTemplateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:50000'],
        ];
    }
}
