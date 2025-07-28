<?php

namespace App\Modules\Analytics\Dto;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FilterDTO
{
    protected User $user;
    protected string|null $search = null;
    protected string|null $from = null;
    protected string|null $to = null;

    protected array $managers = [];

    protected array $leaders = [];
    protected array $departments = [];
    protected array $analytics = [];
    protected array $curators = [];
    protected array $profileTypes = [];
    protected array $issuedTypes = [];
    protected array $platformTypes = [];

    public function __construct(?array $filter = null)
    {
        /** @var User $user */
        $user = Auth::user();
        $this->user = $user;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getSearch(): string|null
    {
        return $this->search;
    }

    public function getISearch(): string|null
    {
        return empty($this->search) ? null : "%{$this->search}%";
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

    public function getDepartments(): array
    {
        return $this->departments;
    }

    public function getAnalytics(): array
    {
        return $this->analytics;
    }

    public function getCurators(): array
    {
        return $this->curators;
    }

    public function getProfileTypes(): array
    {
        return $this->profileTypes;
    }

    public function getIssuedTypes(): array
    {
        return $this->issuedTypes;
    }

    public function getPlatformTypes(): array
    {
        return $this->platformTypes;
    }

    public function getImplodeManagers(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->managers));
    }

    public function getImplodeLeaders(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->leaders));
    }

    public function getImplodeDepartments(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->departments));
    }

    public function getImplodeAnalytics(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->analytics));
    }

    public function getImplodeCurators(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->curators));
    }

    public function getImplodeProfileTypes(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->profileTypes));
    }

    public function getImplodeIssuedTypes(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->issuedTypes));
    }

    public function getImplodePlatformTypes(): string
    {
        return implode(',', array_map(fn($item) => "'$item'", $this->platformTypes));
    }
}
