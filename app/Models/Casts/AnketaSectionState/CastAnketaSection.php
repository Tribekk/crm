<?php

namespace App\Models\Casts\AnketaSectionState;

use App\Enums\AnketaSectionsEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastAnketaSection extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = AnketaSectionsEnum::class;
}
