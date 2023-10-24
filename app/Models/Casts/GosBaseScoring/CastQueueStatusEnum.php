<?php

namespace App\Models\Casts\GosBaseScoring;

use App\Models\Casts\Contracts\AbstractCastEnum;
use App\Service\GosBase\Scoring\Enums\QueueStatusEnum;

class CastQueueStatusEnum extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = QueueStatusEnum::class;
}
