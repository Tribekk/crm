<?php

namespace App\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CurrencyRangeCriteria implements Arrayable
{
    use ArrayableDTO;

    public ?float $from = null;
    public ?float $to = null;

    /**
     * @return bool
     */
    public function hasFrom(): bool
    {
        return !is_null($this->from);
    }

    /**
     * @return bool
     */
    public function hasTo(): bool
    {
        return !is_null($this->to);
    }

    /**
     * @return bool
     */
    public function isNotEmpty(): bool
    {
        return !is_null($this->from)
            || !is_null($this->to);
    }
}
