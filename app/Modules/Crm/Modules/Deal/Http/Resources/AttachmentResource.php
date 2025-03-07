<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttachmentResource extends JsonResource
{
    public function __construct(
        private readonly File $document
    )
    {
        parent::__construct($document);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->document->id,
            'title' => $this->document->title,
        ];
    }
}
