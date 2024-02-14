<?php

namespace App\Http\Requests\Bid\Status;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\FileBag;

/**
 * Class ProposeProjectRequest
 *
 * @property-read string  $name       Наименование документа
 * @property-read FileBag $files      Файл документа
 */
class ProposeProjectRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'files' => ['sometimes', 'array'],
            'files.*' => ['required', 'file', 'max:20000'],
        ];
    }

}
