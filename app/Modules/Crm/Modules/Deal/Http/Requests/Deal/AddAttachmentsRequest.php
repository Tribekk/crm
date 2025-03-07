<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Modules\Crm\Modules\Deal\Dto\AddAttachments\AddAttachmentsDto;
use App\Modules\Crm\Modules\Deal\Dto\AddAttachments\Attachment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * @property-read UploadedFile $attachments
 */
class AddAttachmentsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'attachments' => ['required', 'array'],
            'attachments.*' => ['required', 'file', 'max:20000'],
        ];
    }

    public function transform(): AddAttachmentsDto
    {
        $dto = new AddAttachmentsDto();

        /** @var UploadedFile $file */
        foreach ($this->attachments ?? [] as $file) {
            $attachment = new Attachment();
            $attachment->originalBaseName = $file->getClientOriginalName();
            $attachment->content = $file->getContent();

            $dto->attachments[] = $attachment;
        }

        return $dto;
    }
}
