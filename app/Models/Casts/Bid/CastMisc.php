<?php

namespace App\Models\Casts\Bid;

use App\Models\JSONStructures\Bid\Misc;
use App\Models\Casts\Contracts\AbstractCastJSON;

class CastMisc extends AbstractCastJSON
{
    protected string $castClass = Misc::class;
}
