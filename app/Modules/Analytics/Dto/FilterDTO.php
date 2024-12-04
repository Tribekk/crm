<?php

namespace App\Modules\Analytics\Dto;

use Api\Internal\Secure\Analytics\Service\DateTransformer\DateTransformer;
use Carbon\Carbon;

class FilterDTO
{
    private string $from;
    private string $to;

    public function __construct(?array $filter = null)
    {
        $this->from = "{$filter['year']}-{$filter['month']}-01 00:00:00";
        $this->to = Carbon::parse($this->from)->endOfMonth()->format('Y-m-d H:i:s');
    }

    public function getFrom(): string
    {
        return $this->from;
    }

    public function getTo(): string
    {
        return $this->to;
    }
}
