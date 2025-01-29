<?php

namespace App\Models\Casts\Certificate;

use App\Models\Casts\Contracts\AbstractCastJSON;
use App\Models\JSONStructures\Certificate\Info;

class CastInfo extends AbstractCastJSON
{
    protected string $castClass = Info::class;
}
