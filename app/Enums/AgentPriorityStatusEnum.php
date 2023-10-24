<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class AgentPriorityStatusEnum
 * Статусы приоритетности агента
 *
 * @method static AgentPriorityStatusEnum BASIC()
 * @method static AgentPriorityStatusEnum PREMIUM()
 * @method static AgentPriorityStatusEnum GOLD()
 * 
 * @method static AgentPriorityStatusEnum from($value)
 *
 * @template T
 * @extends \MyCLabs\Enum\Enum<T>
 *
 * @package App\Enums
 */
class AgentPriorityStatusEnum extends Enum
{
    public const BASIC = 0;
    public const PREMIUM = 1;
    public const GOLD = 2;
}
