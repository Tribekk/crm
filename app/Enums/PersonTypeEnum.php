<?php

namespace App\Enums;

/**
 * @method static PersonTypeEnum DIRECTOR()
 * @method static PersonTypeEnum ACCOUNTANT()
 */
class PersonTypeEnum extends AbstractEnum
{
    public const DIRECTOR = 'DIRECTOR';
    public const ACCOUNTANT = 'accountant';

    protected static array $texts = [
        self::DIRECTOR => 'ЕИО',
        self::ACCOUNTANT => 'Главный бухгалтер',
    ];
}
