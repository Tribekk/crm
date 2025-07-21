<?php

namespace App\Source\EgrulItsoftRu;

use App\Source\EgrulItsoftRu\Dto\CompanyDto;

abstract class AbstractParser
{
    public function __construct(protected readonly object $content)
    {
    }

    abstract public function parse(): CompanyDto;
}
