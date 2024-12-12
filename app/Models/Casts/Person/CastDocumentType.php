<?php

namespace App\Models\Casts\Person;

use App\Enums\Bid\Documents\DocumentTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastDocumentType extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = DocumentTypeEnum::class;
}
