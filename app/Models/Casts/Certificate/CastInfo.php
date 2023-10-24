<?php

namespace App\Models\Casts\Certificate;

use App\Models\JSONStructures\Certificate\Info;
use App\Models\Casts\Contracts\AbstractCastJSON;

class CastInfo extends AbstractCastJSON
{
    protected string $castClass = Info::class;
}
