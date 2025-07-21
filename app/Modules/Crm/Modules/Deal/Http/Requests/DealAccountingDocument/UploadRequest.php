<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\DealAccountingDocument;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

/**
 * @property-read UploadedFile $file
 * @property-read string       $documentId
 */
class UploadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:50000'],
            'documentId' => ['required', 'string', Rule::exists('documents', 'id')],
        ];
    }
}
