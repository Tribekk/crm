<?php

namespace App\Modules\Crm\Modules\Deal\Dto\Criteria;

use App\Dto\CurrencyRangeCriteria;
use App\Dto\DateRangeCriteria;
use App\Dto\ManagerCriteria;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Filter implements Arrayable
{
    use ArrayableDTO;

    public ?string $search = null;
    public ?ManagerCriteria $managers = null;
    public ?DateRangeCriteria $createdAt = null;
    public ?string $title = null;
    public ?string $board = null;
    public ?array $states = null;
    public ?array $statesNot = null;
    public ?array $departments = null;
    public ?array $clientTypes = null;
    public ?array $productTypes = null;
    public ?array $sourceTypes = null;
    public ?array $sourceChannels = null;
    public ?CurrencyRangeCriteria $sum = null;
    public ?DateRangeCriteria $paidFor = null;
    public ?array $isBudgetPaidFor = null;
    public ?DateRangeCriteria $budgetPaidFor = null;
    public ?CurrencyRangeCriteria $budgetCompany = null;
    public ?string $companyInn = null;
    public ?string $companyOgrn = null;
    public ?string $companyName = null;
    public ?DateRangeCriteria $tasksCreatedAt = null;
    public ?DateRangeCriteria $tasksClosedAt = null;
    public ?array $tasksAuthor = null;
    public ?array $tasksResponsible = null;
    public ?array $tasksCurator = null;
    public ?array $tasksStatuses = null;
    public ?array $agentsPlatformTypes = null;

    /**
     * @return bool
     */
    public function hasCompanyCriteria(): bool
    {
        return !empty($this->companyInn)
            || !empty($this->companyOgrn)
            || !empty($this->companyName);
    }

    /**
     * @return bool
     */
    public function hasStateCriteria(): bool
    {
        return !empty($this->states)
            || !empty($this->statesNot);
    }

    /**
     * @return bool
     */
    public function hasCommissionCriteria(): bool
    {
        return !empty($this->isBudgetPaidFor)
            || ($this->budgetPaidFor && $this->budgetPaidFor->isNotEmpty())
            || ($this->budgetCompany && $this->budgetCompany->isNotEmpty());
    }

    /**
     * @return bool
     */
    public function hasTasksCriteria(): bool
    {
        return ($this->tasksClosedAt && $this->tasksClosedAt->isNotEmpty())
            || ($this->tasksCreatedAt && $this->tasksCreatedAt->isNotEmpty())
            || !empty($this->tasksAuthor)
            || !empty($this->tasksResponsible)
            || !empty($this->tasksCurator)
            || !empty($this->tasksStatuses);
    }

    /**
     * @return bool
     */
    public function hasAgentsCriteria(): bool
    {
        return !empty($this->agentsPlatformTypes);
    }
}
