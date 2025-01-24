<?php

namespace App\Crm\Modules\Deal\Http\Requests\Deal;

use App\Core\Http\Requests\TransformableRequest;
use App\Crm\Modules\Deal\Dto\AddAttachmentsFromCloud\AddAttachmentsDto;

class AddAttachmentsFromCloudRequest extends TransformableRequest
{
    public function rules(): array
    {
        return [
            'sourceLocations' => ['required', 'array'],
            'sourceLocations.*' => ['required', 'string'],
        ];
    }

    public function getTransformerClass(): string
    {
        return AddAttachmentsDto::class;
    }
}
