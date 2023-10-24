<?php

namespace App\Models\Casts\Commission;

use App\Models\Casts\Contracts\AbstractCastJSON;
use App\Models\JSONStructures\Commission\DesiredDiscountInfo;

class CastDesiredDiscountInfo extends AbstractCastJSON
{
    protected string $castClass = DesiredDiscountInfo::class;
}
