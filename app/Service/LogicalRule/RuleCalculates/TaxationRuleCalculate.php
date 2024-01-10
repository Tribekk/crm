<?php

namespace App\Service\LogicalRule\RuleCalculates;

use App\Models\DTO\LogicalRuleDTO;

/**
 * Правило: система налогообложения
 *
 */
class TaxationRuleCalculate extends AbstractRuleCalculate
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
        return in_array($this->bid->principal->taxation_system->getValue(), $rule->value);
    }
}
