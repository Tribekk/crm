<?php

namespace App\Models\DTO;

use App\Enums\LogicalOperatorEnum;
use App\Enums\LogicalRuleEnum;

/**
 * Class LogicalRuleDTO
 */
class LogicalRuleDTO
{
    /** @var LogicalRuleEnum Ключ правила */
    public LogicalRuleEnum $rule;

    /** @var array|int Значение правила */
    public $value;

    /** @var int Порядок сортировки */
    public int $order;

    /** @var LogicalOperatorEnum Операция: конъюнкция, дизъюнкция */
    public LogicalOperatorEnum $operator;

    /** @var null|bool Результат */
    public ?bool $result = null;

    /**
     * @param $args
     *
     * @return LogicalRuleDTO
     */
    public static function transform($args): LogicalRuleDTO
    {
        $logicalRuleDTO = new LogicalRuleDTO();
        $logicalRuleDTO->rule = LogicalRuleEnum::tryFrom($args->rule ?? '') ?? LogicalRuleEnum::DEFAULT;
        $logicalRuleDTO->value = $args->value ?? 0;
        $logicalRuleDTO->order = $args->order ?? 0;
        $logicalRuleDTO->operator = LogicalOperatorEnum::tryFrom($args->operator ?? 0) ?? LogicalOperatorEnum::OR;
        return $logicalRuleDTO;
    }

}
