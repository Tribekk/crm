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
            'object' => ['nullable', 'string'],
            'type' => ['nullable', 'string'],
            'title' => ['nullable', 'string'],
        ];
    }
}
