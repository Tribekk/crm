<?php

namespace App\Modules\Analytics\Dto;

use App\Enums\PeriodsEnum;
use App\Helpers\Helper;
use Carbon\Carbon;
use Kreait\Firebase\Contract\Auth;

class FilterDTO
{
    private string|null $from = null;
    private string|null $to = null;

    private array $managers = [];

    public function __construct(?array $filter = null)
    {
        if (!empty($filter['year']) && !empty($filter['month'])) {
            $this->from = "{$filter['year']}-{$filter['month']}-01 00:00:00";
            $this->to = Carbon::parse($this->from)->endOfMonth()->format('Y-m-d H:i:s');
        } elseif (!empty($filter['period'])) {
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
            if ($filter['managers']['type'] === 'all') {
                $this->managers = [];
            } elseif ($filter['managers']['type'] === 'my') {
                $this->managers = auth()->user() ? [auth()->user()->id] : [];
            }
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

    public function getManagers(): array
    {
        return $this->managers;
    }

    public function getImplodeManagers(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->managers));
    }
}
