<?php

namespace App\Service\LogicalRule\RuleCalculates;

use App\Models\Bids\Bid;
use App\Models\DTO\LogicalRuleDTO;

abstract class AbstractRuleCalculate
{
    /**
     * Проверить выполнение условия для заявки
     */
    public function __construct(
        protected readonly Bid $bid
    )
    {

    }

    /**
     * Проверить, выполняется ли условие для заявки
     *
     * @param LogicalRuleDTO $rule
     *
     * @return bool
     */
    abstract public function check(LogicalRuleDTO $rule): bool;
}
