<?php

namespace App\Models\Casts\Person;

use App\Models\Casts\Contracts\AbstractCastJSON;
use App\Models\JSONStructures\Shareholder\Share;

class CastShare extends AbstractCastJSON
{
    protected string $castClass = Share::class;
}
