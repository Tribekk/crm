<?php

namespace App\Http\Resources\Document;

use App\Enums\Document\DocumentGeneratorEnum;
use App\Models\DocumentGenerator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;

class DocumentGeneratorResource extends JsonResource
{
    public function __construct(
        private readonly DocumentGenerator $generator
    )
    {
        parent::__construct($generator);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->generator->id,
            'title' => $this->generator->title,
            'generator' => $this->generator->generator,
            'method' => $this->generator->method,
            'generator_title' => DocumentGeneratorEnum::from($this->generator->generator)->getTitle(),
            'template' => $this->generator->template,
            'filename' => $this->generator->template ? File::basename($this->generator->template) : null,
            'priority' => $this->generator->priority,
            'rule_legal_form' => $this->generator->rule_legal_form,
            'rule_organization' => $this->generator->rule_organization,
            'rule_package' => $this->generator->rule_package,
            'object_count' => $this->generator->objects->count(),
            'extension' => call_user_func($this->generator->generator . '::getExtension'),
        ];
    }
}
