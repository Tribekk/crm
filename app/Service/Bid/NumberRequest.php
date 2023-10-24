<?php

namespace App\Service\Bid;

use Illuminate\Support\Carbon;

class NumberRequest
{
    /**
     * @param mixed $id
     */
    public function __construct(
        private mixed $id,
        private Carbon $date,
    )
    {
    }

    /**
     * @param mixed $id
     * 
     * @return self
     */
    public static function forId(mixed $id): self
    {
        return new self($id, now());
    }

    /**
     * @param Carbon $date
     * 
     * @return self
     */
    public function withDate(Carbon $date): self
    {
        $this->date = $date;
        
        return $this;
    }

    /**
     * @return string
     */
    public function toDefault(): string
    {
        return str_pad($this->id, 6, '0', STR_PAD_LEFT) . '/' . $this->date->format('y');
    }
}
