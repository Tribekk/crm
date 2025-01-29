<?php

namespace App\Enums;

/**
 * @method static PersonPositionEnum CEO() - Генеральный директор
 * @method static PersonPositionEnum DEPUTY_CEO() - Заместитель генерального директора
 * @method static PersonPositionEnum DIRECTOR() - Директор
 * @method static PersonPositionEnum DEPUTY_DIRECTOR() - Заместитель директора
 * @method static PersonPositionEnum EXECUTIVE_DIRECTOR() - Исполнительный директор
 * @method static PersonPositionEnum MANAGER() - Управляющий
 * @method static PersonPositionEnum PRESIDENT() - Президент
 * @method static PersonPositionEnum TEMPORARY_MANAGER() - ВРИО
 * @method static PersonPositionEnum HEAD_DOCTOR() - Главный врач
 * @method static PersonPositionEnum OTHER() - Иное
 */
class PersonPositionEnum extends AbstractEnum
{
    public const CEO = 'CEO';
    public const DEPUTY_CEO = 'DEPUTY_CEO';
    public const DIRECTOR = 'DIRECTOR';
    public const DEPUTY_DIRECTOR = 'DEPUTY_DIRECTOR';
    public const MANAGER = 'MANAGER';
    public const PRESIDENT = 'PRESIDENT';
    public const TEMPORARY_MANAGER = 'TEMPORARY_MANAGER';
    public const EXECUTIVE_DIRECTOR = 'EXECUTIVE_DIRECTOR';
    public const HEAD_DOCTOR = 'HEAD_DOCTOR';
    public const OTHER = 'OTHER';

    protected static array $texts = [
        self::CEO => 'Генеральный директор',
        self::DEPUTY_CEO => 'Заместитель генерального директора',
        self::DIRECTOR => 'Директор',
        self::DEPUTY_DIRECTOR => 'Заместитель директора',
        self::MANAGER => 'Управляющий',
        self::PRESIDENT => 'Президент',
        self::TEMPORARY_MANAGER => 'ВРИО',
        self::EXECUTIVE_DIRECTOR => 'Исполнительный директор',
        self::HEAD_DOCTOR => 'Главный врач',
        self::OTHER => 'Иное',
    ];
}
