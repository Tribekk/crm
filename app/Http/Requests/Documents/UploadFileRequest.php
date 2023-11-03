<?php

namespace App\Http\Requests\Documents;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property-read string                        $name
 * @property-read \Illuminate\Http\UploadedFile $file
 */
class UploadFileRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'min:1', 'max:10000'],
            'name' => ['nullable', 'string'],
        ];
    }
    
    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'file.min' => 'Загружаемый файл должен быть более 0 байт',
        ];
    }
    
    /**
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge(
            [
                'name' => empty($this->name) ? null : $this->name,
            ]
        );
    }
}
