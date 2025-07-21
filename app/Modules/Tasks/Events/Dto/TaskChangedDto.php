<?php

namespace App\Modules\Tasks\Events\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Tasks\Enums\EventType;
use Illuminate\Contracts\Support\Arrayable;

class TaskChangedDto implements Arrayable
{
    use ArrayableDTO;

    public function __construct(
        public readonly string    $initiatorId,
        public readonly EventType $eventType
    )
    {
    }
}
