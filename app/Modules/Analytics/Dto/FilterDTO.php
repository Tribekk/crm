<?php

namespace App\Modules\Analytics\Dto;

use App\Enums\PeriodsEnum;
use App\Helpers\Helper;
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
        if (!empty($filter['period'])) {
            $period = Helper::periodToDateConverter(
                PeriodsEnum::from($filter['period']['type']),
                $filter['period']['from'],
                $filter['period']['to']
            );
            $this->from = $period[0]->format('Y-m-d H:i:s');
            $this->to = $period[1]->format('Y-m-d H:i:s');;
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
