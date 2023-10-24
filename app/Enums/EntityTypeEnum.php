<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class EntityTypeEnum
 * Типы организации
 *
 * @method static EntityTypeEnum TYPE_PRINCIPAL() Принципал - Клиент
 * @method static EntityTypeEnum TYPE_CUSTOMER() Бенефициар - Заказчик
 * @method static EntityTypeEnum TYPE_CLIENT() Клиент
 *
 * @method static EntityTypeEnum from($value)
 *
 * @package App\Enums
 */
class EntityTypeEnum extends Enum
{
    /** Принципал */
    public const TYPE_PRINCIPAL = 'principal';

    /** Заказчик */
    public const TYPE_CUSTOMER = 'customer';


    /** Клиент */
    public const TYPE_CLIENT = 'client';
}
