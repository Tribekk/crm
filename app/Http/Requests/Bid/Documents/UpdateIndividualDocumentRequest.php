<?php

namespace App\Http\Requests\Bid\Documents;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CreateIndividualDocumentRequest
 *
 * @property-read string|null $title
 * @property-read string|null $description
 * @property-read bool        $is_required
 *
 * @package App\Http\Requests\Bid\Documents
 */
class UpdateIndividualDocumentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'is_required' => ['required', 'bool'],
        ];
    }
}
