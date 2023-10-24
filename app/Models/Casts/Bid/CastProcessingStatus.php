<?php

namespace App\Models\Casts\Bid;

use App\Enums\BidProcessingStatusEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastProcessingStatus extends AbstractCastEnum
{
    protected string $castClass = BidProcessingStatusEnum::class;
}
