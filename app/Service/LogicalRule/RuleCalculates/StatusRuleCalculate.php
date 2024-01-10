<?php

namespace App\Service\LogicalRule\RuleCalculates;

use App\Models\DTO\LogicalRuleDTO;

/**
 * Правило: статус заявки
 *
 */
class StatusRuleCalculate extends AbstractRuleCalculate
{
    /**
     * Проверить, выполняется ли условие для заявки
     *
     * @param LogicalRuleDTO $rule
     *
     * @return bool
     */
    public function check(LogicalRuleDTO $rule): bool
    {
        return in_array($this->bid->status, $rule->value);
    }
}
