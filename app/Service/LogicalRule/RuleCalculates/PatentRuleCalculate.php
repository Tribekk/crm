<?php

namespace App\Service\LogicalRule\RuleCalculates;

use App\Models\DTO\LogicalRuleDTO;

/**
 * Правило: патент
 */
class PatentRuleCalculate extends AbstractRuleCalculate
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
        // 0: Есть патент; 1: Нет
        return ($rule->value === 0 && $this->bid->principal->is_patent_used)
            || ($rule->value === 1 && !$this->bid->principal->is_patent_used);
    }
}
