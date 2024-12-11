<?php

namespace App\Modules\Analytics\Dto;

use Carbon\Carbon;

class FilterDTO
{
    private string|null $from = null;
    private string|null $to = null;

    private bool $onlyMy = false;

    public function __construct(?array $filter = null)
    {
        if (!empty($filter['year']) && !empty($filter['month'])) {
            $this->from = "{$filter['year']}-{$filter['month']}-01 00:00:00";
            $this->to = Carbon::parse($this->from)->endOfMonth()->format('Y-m-d H:i:s');
        }
        if (!empty($filter['from']) && !empty($filter['to'])) {
            $this->from = Carbon::parse($filter['from'])->format('Y-m-d H:i:s');
            $this->to = Carbon::parse($filter['to'])->format('Y-m-d H:i:s');
        }
        if ($filter['onlyMy'] ?? false) {
            $this->onlyMy = $filter['onlyMy'];
        }
    }

    public function getFrom(): string|null
    {
        return $this->from;
    }

    public function getTo(): string|null
    {
        return $this->to;
    }

    public function onlyMy(): bool
    {
        return $this->onlyMy;
    }
}
