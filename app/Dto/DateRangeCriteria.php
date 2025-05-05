<?php

namespace App\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DateRangeCriteria implements Arrayable
{
    use ArrayableDTO;
    public ?string $from = null;
    public ?string $to = null;

    /**
     * @return bool
     */
    public function hasFrom(): bool
    {
        return !empty($this->from);
    }

    /**
     * @return bool
     */
    public function hasTo(): bool
    {
        return !empty($this->to);
    }

    /**
     * @return bool
     */
    public function isNotEmpty(): bool
    {
        return !empty($this->from)
            || !empty($this->to);
    }
}
