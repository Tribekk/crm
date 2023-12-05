<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class UserTypeEnum
 * Типы пользователя
 *
 * @method static UserTypeEnum TYPE_ENTITY() Принципал
 * @method static UserTypeEnum TYPE_EMPLOYEE() Сотрудник
 * @method static UserTypeEnum TYPE_AGENT() Агент
 *
 * @method static UserTypeEnum from($value)
 *
 * @package App\Enums
 */
class UserTypeEnum extends Enum
{
    /** Администратор */
    public const TYPE_EMPLOYEE = 'employee';
    public const TYPE_AGENT = 'agent';

    /** Принципал */
    public const TYPE_ENTITY = 'entity';

    protected static array $titles = [
        self::TYPE_EMPLOYEE => 'Сотрудник',
        self::TYPE_AGENT => 'Агент',
        self::TYPE_ENTITY => 'Прямой клиент',
    ];

    /**
     * @return null|string
     */
    public function getTitle(): ?string
    {
        return self::$titles[$this->getValue()] ?? null;
    }
}
