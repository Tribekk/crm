<?php

namespace App\Modules\Analytics\Dto;

use App\Enums\PeriodsEnum;
use App\Enums\PlatformEnum;
use App\Helper\Helper;
use Carbon\Carbon;

class AnalyticsFilterDTO extends FilterDTO
{
    public function __construct(?array $filter = null)
    {
        $period = Helper::periodToDateConverter(
            PeriodsEnum::tryFrom($filter['period']['type']) ?? PeriodsEnum::TODAY,
            $filter['period']['from'] ? Carbon::parse($filter['period']['from']) : null,
            $filter['period']['to'] ? Carbon::parse($filter['period']['to']) : null,
        );
        $this->from = $period[0]->format('Y-m-d H:i:s');
        $this->to = $period[1]->format('Y-m-d H:i:s');
        $this->search = $filter['search'] ?? null;
        $this->managers = $filter['managers'] ?? [];
        $this->leaders = $filter['leaders'] ?? [];
        $this->departments = $filter['departments'] ?? [];
        $this->analytics = $filter['analytics'] ?? [];
        $this->curators = $filter['curators'] ?? [];
        $this->profileTypes = $filter['profileTypes'] ?? [];
        $this->issuedTypes = $filter['issuedTypes'] ?? [];
        $this->platformTypes = $filter['platformTypes'] ?? [];
        parent::__construct($filter);
    }
}
