<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class AgentStatusEnum
 * Статусы агента
 *
 * @method static AgentActivityEnum NEW() Новый агент
 * @method static AgentActivityEnum SLEEPING() Спящий агент
 * @method static AgentActivityEnum AWAKENED() Разбуженный агент
 * @method static AgentActivityEnum ACCOMPANIED() На сопровождении
 * @method static AgentActivityEnum STANDARD() Стандартный агент
 * 
 * @method static AgentActivityEnum from($value)
 *
 * @template T
 * @extends \MyCLabs\Enum\Enum<T>
 *
 * @package App\Enums
 */
class AgentActivityEnum extends Enum
{
    public const NEW = 0;
    public const SLEEPING = 1;
    public const AWAKENED = 2;
    public const ACCOMPANIED = 3;
    public const STANDARD = 4;
}
