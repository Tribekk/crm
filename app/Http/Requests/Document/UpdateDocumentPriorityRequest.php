<?php

namespace App\Http\Requests\Document;

/**
 * Class UpdateDocumentPriorityRequest
 *
 * @property-read   array $documents
 *
 * @package App\Http\Requests\Document
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateDocumentPriorityRequest extends CreateDocumentRequest
{
    public function rules(): array
    {
        return [
            'documents' => ['required', 'array'],
            'documents.*.id' => ['required', 'string'],
        ];
    }
}
