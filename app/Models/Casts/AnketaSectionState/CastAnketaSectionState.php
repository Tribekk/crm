<?php

namespace App\Models\Casts\AnketaSectionState;

use App\Enums\AnketaSectionStatesEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastAnketaSectionState extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = AnketaSectionStatesEnum::class;
}
