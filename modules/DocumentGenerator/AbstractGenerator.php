<?php

namespace Modules\DocumentGenerator;

use App\Enums\ExtensionEnum;
use App\Models\DocumentGenerator;
use Carbon\Carbon;

abstract class AbstractGenerator
{
    protected string|null $path = null;

    public function __construct(protected DocumentGenerator $template)
    {

    }

    abstract public function generate(): static;

    abstract public function save(string $directory): static;

    abstract public static function getExtension(): ExtensionEnum;

    /**
     * @return string
     */
    public function filename(): string
    {
        $dt = Carbon::now()->format('Y-m-d H-i-s');
        return "{$this->documentGenerator->document->title} {$dt}"
            . '.' . $this::getExtension()->value;
    }

    /**
     * @return string
     */
    public function getPath(): string
    {
        return $this->path;
    }
}
