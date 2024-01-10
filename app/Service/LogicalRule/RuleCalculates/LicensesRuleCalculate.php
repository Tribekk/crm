<?php

namespace App\Service\LogicalRule\RuleCalculates;

use App\Models\DTO\LogicalRuleDTO;

/**
 * Правило: наличие лицензий
 *
 */
class LicensesRuleCalculate extends AbstractRuleCalculate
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
        // 0: Есть лицензии; 1: Нет
        return ($rule->value === 0 && !$this->bid->principal->licenseList->isEmpty())
            || ($rule->value === 1 && $this->bid->principal->licenseList->isEmpty());
    }
}
