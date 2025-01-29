<?php

namespace App\Models\Casts\Bid;

use App\Models\Casts\Contracts\AbstractCastJSON;
use App\Models\JSONStructures\Bid\Misc;

class CastMisc extends AbstractCastJSON
{
    protected string $castClass = Misc::class;
}
