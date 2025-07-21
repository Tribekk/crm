<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Modules\Crm\Modules\Deal\Dto\AddAttachmentDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * @property-read UploadedFile $file
 */
class AddAttachmentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:50000'],
        ];
    }

    public function transform(): AddAttachmentDto
    {
        $dto = new AddAttachmentDto();

        $dto->originalBaseName = $this->file->getClientOriginalName();
        $dto->content = $this->file->getContent();

        return $dto;
    }
}
