<?php

namespace App\Models\Casts\SigningLink;

use App\Enums\SigningLinkDestinationEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastDestination extends AbstractCastEnum
{
    protected string $castClass = SigningLinkDestinationEnum::class;
}