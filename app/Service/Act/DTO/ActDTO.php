<?php

namespace App\Service\Act\DTO;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class ActDTO implements Arrayable
{
    use ArrayableDTO;

    /**
     * @var \Carbon\Carbon
     */
    public Carbon $from;

    /**
     * @var \Carbon\Carbon
     */
    public Carbon $to;

    /**
     * @var \App\Service\Act\DTO\StatisticsDTO
     */
    public StatisticsDTO $statistics;

    /**
     * @var \Illuminate\Support\Collection
     */
    public Collection $bids;


}
