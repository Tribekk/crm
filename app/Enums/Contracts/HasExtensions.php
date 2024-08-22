<?php

namespace App\Enums\Contracts;

/**
 *
 */
interface HasExtensions
{
    public function in(...$enums): bool;
}
