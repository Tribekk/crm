<?php

namespace App\Modules\Analytics\Dto;

use Carbon\Carbon;

class AnalyticsFilterDTO extends FilterDTO
{
    public function __construct(?array $filter = null)
    {
        if (!empty($filter['year']) && !empty($filter['month'])) {
            $this->from = "{$filter['year']}-{$filter['month']}-01 00:00:00";
            $this->to = Carbon::parse($this->from)->endOfMonth()->format('Y-m-d H:i:s');
        }
        if (!empty($filter['managers'] ?? null)) {
            $this->managers = $filter['managers'];
        }
        if (!empty($filter['leaders'] ?? null)) {
            $this->leaders = $filter['leaders'];
        }
        if (!empty($filter['profileTypes'] ?? null)) {
            $this->profileTypes = $filter['profileTypes'];
        }
        if (!empty($filter['issuedTypes'] ?? null)) {
            $this->issuedTypes = $filter['issuedTypes'];
        }
        parent::__construct($filter);
    }
}
