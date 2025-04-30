<?php

namespace App\Modules\Crm\Modules\Deal\Dto\List;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Filter implements Arrayable
{
    use ArrayableDTO;

    public ?string $search = null;
    public ?array $managers = null;
    public ?DateRange $createdAt = null;
    public ?string $title = null;
    public ?array $boards = null;
    public ?array $states = null;
    public ?array $statesNot = null;
    public ?array $departments = null;
    public ?array $clientTypes = null;
    public ?array $productTypes = null;
    public ?array $sourceTypes = null;
    public ?array $sourceChannels = null;
    public ?CurrencyRange $budgetCompany = null;
    public ?CurrencyRange $sum = null;
    public ?DateRange $paidFor = null;
    public ?array $isBudgetPaidFor = null;
    public ?DateRange $budgetPaidFor = null;
    public ?string $companyInn = null;
    public ?string $companyOgrn = null;
    public ?string $companyName = null;
    public ?DateRange $tasksCreatedAt = null;
    public ?DateRange $tasksClosedAt = null;
    public ?array $tasksAuthor = null;
    public ?array $tasksResponsible = null;
    public ?array $tasksCurator = null;
    public ?array $tasksStatuses = null;
}
