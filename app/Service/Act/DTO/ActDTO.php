<?php

namespace App\Service\Act\DTO;

use App\Models\Base\Traits\ArrayableDTO;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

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
