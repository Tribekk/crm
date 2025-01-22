<?php

namespace Modules\DocumentGenerator;

use App\Models\DocumentGenerator;

abstract class AbstractGenerator
{
    public function __construct(protected DocumentGenerator $template)
    {

    }

    abstract public function generate(): static;

    abstract public function save(string $path);
}
