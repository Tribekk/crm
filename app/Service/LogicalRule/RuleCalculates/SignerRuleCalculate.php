<?php

namespace App\Service\LogicalRule\RuleCalculates;

use App\Models\DTO\LogicalRuleDTO;

/**
 * Правило: подписант
 *
 */
class SignerRuleCalculate extends AbstractRuleCalculate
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
        // 0: ЕИО не является подписантом; 1: ЕИО является подписантом
        return ($rule->value === 0 && $this->bid->principal->signer)
            || ($rule->value === 1 && !$this->bid->principal->signer);
    }
}
