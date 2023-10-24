<?php

namespace App\Models\Casts\Bid;

use App\Models\JSONStructures\Bid\Settings;
use App\Models\Casts\Contracts\AbstractCastJSON;

class CastSettings extends AbstractCastJSON
{
    protected string $castClass = Settings::class;
}
