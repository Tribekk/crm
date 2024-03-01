<?php

namespace App\Http\Requests\Bid\Discussion;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string $message
 * @property array  $attachedFiles
 *
 */
class PostMessageRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        if (empty($this->attachedFiles)) {
            return [
                'message' => ['required', 'string', 'min:1', 'max:3000'],
            ];
        }
        return [
            'message' => ['nullable', 'string', 'min:1', 'max:3000'],
            'attachedFiles' => ['sometimes', 'array'],
            'attachedFiles.*' => ['required', 'file', 'max:20000'],
        ];
    }

    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge(
            [
                'attachedFiles' => (array)($this->attachedFiles ?? null),
            ]
        );
    }
}
