<?php

namespace App\Models\Casts\Bid;

use App\Models\Casts\Contracts\AbstractCastJSON;
use App\Models\JSONStructures\Bid\Settings;

class CastSettings extends AbstractCastJSON
{
    protected string $castClass = Settings::class;
}
