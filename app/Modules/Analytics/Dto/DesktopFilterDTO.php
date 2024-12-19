<?php

namespace App\Modules\Analytics\Dto;

use App\Enums\PeriodsEnum;
use App\Helpers\Helper;

class DesktopFilterDTO extends FilterDTO
{
    public function __construct(?array $filter = null)
    {
        if (!empty($filter['period'])) {
            $period = Helper::periodToDateConverter(
                PeriodsEnum::from($filter['period']['type']),
                $filter['period']['from'],
                $filter['period']['to']
            );
            $this->from = $period[0]->format('Y-m-d H:i:s');
            $this->to = $period[1]->format('Y-m-d H:i:s');;
        }
        if (!empty($filter['managers'] ?? null)) {
            $this->managers = $filter['managers']['selected'] ?? [];
            if (($filter['managers']['type'] ?? null) === 'all') {
                $this->managers = [];
            } elseif (($filter['managers']['type'] ?? null) === 'my') {
                $this->managers = auth()->user() ? [auth()->user()->id] : [];
            }
        }
        parent::__construct($filter);
    }
}
