<?php

namespace App\Http\Requests\Document;

/**
 * Class UpdateDocumentRequest
 *
 * @property-read   string|null $object
 * @property-read   string|null $type
 * @property-read   string|null $title
 *
 * @package App\Http\Requests\Document
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateDocumentRequest extends CreateDocumentRequest
{
    public function rules(): array
    {
        return [
            'object' => ['nullable', 'string'],
            'type' => ['nullable', 'string'],
            'title' => ['nullable', 'string'],
            'method' => ['nullable', 'string'],
            'after_document_id' => ['nullable', 'string'],
            'rule_framework_agreement' => ['boolean'],
        ];
    }
}
