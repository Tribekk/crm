<?php

namespace App\Http\Requests\Bid\Discussion;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string $storedName
 * @property string $originalName
 *
 */
class DownloadMessageFileRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'storedName' => ['required', 'string'],
            'originalName' => ['required', 'string'],
        ];
    }
}
