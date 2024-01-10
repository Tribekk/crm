<?php

namespace App\Service\LogicalRule\RuleCalculates;

use App\Models\DTO\LogicalRuleDTO;

/**
 * Правило: акционерное общество
 */
class LegalFormRuleCalculate extends AbstractRuleCalculate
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
        // 0: АО; 1: Не АО
        return ($rule->value === 0 && $this->bid->principal->isSharerLegalForm())
            || ($rule->value === 1 && !$this->bid->principal->isSharerLegalForm());
    }
}
