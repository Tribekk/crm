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
     * @var Carbon
     */
    public Carbon $from;

    /**
     * @var Carbon
     */
    public Carbon $to;

    /**
     * @var StatisticsDTO
     */
    public StatisticsDTO $statistics;

    /**
     * @var Collection
     */
    public Collection $bids;


}
