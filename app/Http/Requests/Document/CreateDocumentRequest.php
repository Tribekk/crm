<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CreateDocumentRequest
 *
 * @property-read   string $object
 * @property-read   string $type
 * @property-read   string $title
 *
 * @package App\Http\Requests\Document
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateDocumentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'object' => ['required', 'string'],
            'type' => ['required', 'string'],
            'title' => ['required', 'string'],
            'method' => ['nullable', 'string'],
            'after_document_id' => ['nullable', 'string'],
            'rule_framework_agreement' => ['boolean'],
        ];
    }
}
