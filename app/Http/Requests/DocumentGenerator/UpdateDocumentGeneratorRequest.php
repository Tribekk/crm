<?php

namespace App\Http\Requests\DocumentGenerator;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateDocumentRequest
 *
 * @property-read   array $generators
 *
 * @package App\Http\Requests\Document
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateDocumentGeneratorRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'generators' => ['required', 'array'],
            'generators.*.title' => ['nullable', 'string'],
            'generators.*.generator' => ['nullable', 'string'],
            'generators.*.template' => ['nullable', 'string'],
            'generators.*.previous_template' => ['nullable', 'string'],
            'generators.*.rule_legal_form' => ['nullable', 'string'],
            'generators.*.rule_organization' => ['nullable', 'string'],
            'generators.*.rule_package' => ['nullable', 'string'],
        ];
    }
}
