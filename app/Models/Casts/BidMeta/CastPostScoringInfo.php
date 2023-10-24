<?php

namespace App\Models\Casts\BidMeta;

use App\Models\Casts\Contracts\AbstractCastJSON;
use App\Models\JSONStructures\BidMeta\PostScoringInfo;

class CastPostScoringInfo extends AbstractCastJSON
{
    protected string $castClass = PostScoringInfo::class;
}
