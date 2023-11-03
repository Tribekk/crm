<?php

namespace App\Http\Requests\Documents;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property-read array $certificate
 * @property-read array $documents
 * @property-read \App\Models\User $user
 */
class SaveSignedDocumentsRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'documents.*.name' => ['required', 'string'],
            'documents.*.signature' => ['required', 'string'],
            'documents.*.cabinet' => ['required', 'string'],
            'certificate' => ['required', 'array'],
        ];
    }
    
    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge(
            [
                'user' => auth()->user(),
            ]
        );
    }
}
