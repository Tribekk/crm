<?php

namespace App\Models\Casts\GosBaseScoring;

use App\Models\Casts\Contracts\AbstractCastEnum;
use App\Service\GosBase\Scoring\Enums\QueueTypeEnum;

class CastQueueTypeEnum extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = QueueTypeEnum::class;
}
