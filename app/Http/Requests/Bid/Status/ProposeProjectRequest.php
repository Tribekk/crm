<?php

namespace App\Http\Requests\Bid\Status;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * Class ProposeProjectRequest
 *
 * @property-read string       $comment   Комментарий банка
 * @property-read string       $name      Наименование документа
 * @property-read UploadedFile $file      Файл документа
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
            'file' => ['required', 'file', 'max:20000'],
            'comment' => ['sometimes', 'string', 'max:191'],
        ];
    }

}
