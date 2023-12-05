<?php

namespace App\Models\Casts\Entity;

use App\Enums\LegalRepresentativeTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastLegalRepresentativeType extends AbstractCastEnum
{
    protected string $castClass = LegalRepresentativeTypeEnum::class;
}
