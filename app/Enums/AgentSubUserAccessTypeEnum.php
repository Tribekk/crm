<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class AgentSubUserAccessTypeEnum
 * Тип доступа
 *
 * @method static AgentSubUserAccessTypeEnum ACCESS_ALL() Видит все заявки
 * @method static AgentSubUserAccessTypeEnum ACCESS_FREE() Видит свои заявки и не привязанные к другим суб-агентам
 * @method static AgentSubUserAccessTypeEnum ACCESS_OWN() Видит только свои заявки
 *
 * @method static AgentSubUserAccessTypeEnum from($value)
 * 
 * @package App\Enums
 */
class AgentSubUserAccessTypeEnum extends Enum
{
    private const ACCESS_ALL = 0;
    private const ACCESS_FREE = 1;
    private const ACCESS_OWN = 2;
    
}
