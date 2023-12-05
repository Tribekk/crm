<?php

namespace App\Models\Casts\Bid\ExtendedBid;

use App\Enums\ReleaseDocumentsRepresentationTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastReleaseDocumentsRepresentationType extends AbstractCastEnum
{
    protected string $castClass = ReleaseDocumentsRepresentationTypeEnum::class;
}
