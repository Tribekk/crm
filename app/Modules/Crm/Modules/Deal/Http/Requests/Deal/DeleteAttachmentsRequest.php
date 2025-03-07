<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Core\Http\Requests\TransformableRequest;
use App\Modules\Crm\Modules\Deal\Dto\DeleteAttachmentsDto;

/**
 * @property-read array $attachmentIds
 */
class DeleteAttachmentsRequest extends TransformableRequest
{
    public function rules(): array
    {
        return [
            'attachmentIds' => ['required', 'array'],
            'attachmentIds.*' => ['required', 'string'],
        ];
    }

    public function getTransformerClass(): string
    {
        return DeleteAttachmentsDto::class;
    }
}
