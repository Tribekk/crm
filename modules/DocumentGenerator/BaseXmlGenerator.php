<?php

namespace Modules\DocumentGenerator;

use App\Enums\ExtensionEnum;
use App\Models\DocumentGenerator;
use Illuminate\Support\Facades\Storage;

class BaseXmlGenerator extends AbstractGenerator
{
    protected string $content = '';

    /**
     * @param DocumentGenerator $documentGenerator
     */
    public function __construct(
        protected DocumentGenerator $documentGenerator
    )
    {
        parent::__construct($documentGenerator);
    }

    /**
     * @return self
     */
    public function generate(): static
    {
        return $this;
    }

    /**
     * @param string $directory
     *
     * @return $this
     */
    public function save(string $directory): static
    {
        $this->path = $directory . '/' . $this->filename();
        Storage::disk('local')->makeDirectory($directory);
        Storage::disk('local')->put($this->path, $this->content);
        return $this;
    }

    public static function getExtension(): ExtensionEnum
    {
        return ExtensionEnum::XML;
    }
}
