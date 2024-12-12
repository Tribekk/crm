<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Enum LogicalOperatorEnum
 *
 * @package App\Enums
 */
enum LogicalOperatorEnum: int
{
    /** @var int Конъюнкция */
    case AND = 0;

    /** @var int Дизъюнкция */
    case OR = 1;
}
