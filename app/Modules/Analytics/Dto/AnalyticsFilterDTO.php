<?php

namespace App\Modules\Analytics\Dto;

use App\Enums\PeriodsEnum;
use App\Helper\Helper;
use Carbon\Carbon;

class AnalyticsFilterDTO extends FilterDTO
{
    public function __construct(?array $filter = null)
    {
        if (!empty($filter['search'])) {
            $this->search = $filter['search'];
        }
        if (!empty($filter['period'])) {
            $period = Helper::periodToDateConverter(
                PeriodsEnum::from($filter['period']['type']),
                $filter['period']['from'],
                $filter['period']['to']
            );
            $this->from = $period[0]->format('Y-m-d H:i:s');
            $this->to =$period[1]->format('Y-m-d H:i:s');
        } elseif (!empty($filter['year']) && !empty($filter['month'])) {
            $this->from = "{$filter['year']}-{$filter['month']}-01 00:00:00";
            $this->to = Carbon::parse($this->from)->endOfMonth()->format('Y-m-d H:i:s');
        }
        if (!empty($filter['managers'] ?? null)) {
            $this->managers = $filter['managers'];
        }
        if (!empty($filter['leaders'] ?? null)) {
            $this->leaders = $filter['leaders'];
        }
        if (!empty($filter['analytics'] ?? null)) {
            $this->analytics = $filter['analytics'];
        }
        if (!empty($filter['curators'] ?? null)) {
            $this->curators = $filter['curators'];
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
