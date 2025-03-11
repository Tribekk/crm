<?php

namespace App\Modules\Tasks\Service\TimeSpent;

use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Tasks\Enums\TimeSpentType;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

class IntervalDto implements Arrayable
{
    use ArrayableDTO;

    public int $timeSpent = 0;

    public function __construct(
        public Carbon        $start,
        public Carbon        $end,
        public TimeSpentType $type
    )
    {
        $this->timeSpent = $this->end->diffInSeconds($this->start);
    }
}
