<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class AgentStatusEnum
 * Статусы агента
 *
 * @method static AgentStatusEnum NEW() Новый агент
 * @method static AgentStatusEnum WAITING() Документы подписаны агентом
 * @method static AgentStatusEnum ACTIVE() Активный агент
 * 
 * @method static AgentStatusEnum from($value)
 *
 * @template T
 * @extends \MyCLabs\Enum\Enum<T>
 *
 * @package App\Enums
 */
class AgentStatusEnum extends Enum
{
    public const NEW = 0;
    public const WAITING = 3;
    public const ACTIVE = 4;
}
