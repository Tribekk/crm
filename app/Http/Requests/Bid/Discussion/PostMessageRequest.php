<?php

namespace App\Http\Requests\Bid\Discussion;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string $message
 * @property bool   $withSign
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
        return [
            'message' => ['required', 'string', 'min:1', 'max:3000'],
            'withSign' => ['sometimes', 'boolean'],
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
                'withSign' => (bool)$this->withSign,
                'attachedFiles' => (array)($this->attachedFiles ?? null),
            ]
        );
    }
}
