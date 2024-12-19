<?php

namespace App\Modules\Analytics\Dto;

use App\Enums\PeriodsEnum;
use App\Helpers\Helper;
use Carbon\Carbon;
use Kreait\Firebase\Contract\Auth;

class FilterDTO
{
    protected string|null $from = null;
    protected string|null $to = null;

    protected array $managers = [];

    protected array $leaders = [];
    protected array $profileTypes = [];
    protected array $issuedTypes = [];

    public function __construct(?array $filter = null)
    {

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

    public function getLeaders(): array
    {
        return $this->leaders;
    }

    public function getProfileTypes(): array
    {
        return $this->profileTypes;
    }

    public function getIssuedTypes(): array
    {
        return $this->issuedTypes;
    }

    public function getImplodeManagers(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->managers));
    }

    public function getImplodeLeaders(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->leaders));
    }

    public function getImplodeProfileTypes(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->profileTypes));
    }

    public function getImplodeIssuedTypes(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->issuedTypes));
    }
}
