<?php

namespace App\Models\Casts\Person;

use App\Enums\PersonDocumentTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastDocumentType extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = PersonDocumentTypeEnum::class;
}
