<?php

namespace App\Http\Resources\Document;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;

class DocumentGeneratorUploadTemplateResource extends JsonResource
{
    public function __construct(
        private readonly string $template
    )
    {
        parent::__construct($template);
    }

    public function toArray(Request $request): array
    {
        return [
            'template' => $this->template,
            'filename' => $this->template ? File::basename($this->template) : null,
        ];
    }
}
