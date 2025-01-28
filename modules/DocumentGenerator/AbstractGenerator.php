<?php

namespace Modules\DocumentGenerator;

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

    /**
     * @return string
     */
    public function filename(): string
    {
        $dt = Carbon::now()->format('Y-m-d H-i-s');
        return "{$this->documentGenerator->document->title} {$dt}.{$this->documentGenerator->extension}";
    }

    public function getPath(): string
    {
        return $this->path;
    }
}
