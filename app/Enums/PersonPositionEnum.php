<?php

namespace App\Enums;

/**
 * @method static \App\Enums\PersonPositionEnum CEO() - Генеральный директор
 * @method static \App\Enums\PersonPositionEnum DEPUTY_CEO() - Заместитель генерального директора
 * @method static \App\Enums\PersonPositionEnum DIRECTOR() - Директор
 * @method static \App\Enums\PersonPositionEnum DEPUTY_DIRECTOR() - Заместитель директора
 * @method static \App\Enums\PersonPositionEnum EXECUTIVE_DIRECTOR() - Исполнительный директор
 * @method static \App\Enums\PersonPositionEnum MANAGER() - Управляющий
 * @method static \App\Enums\PersonPositionEnum PRESIDENT() - Президент
 * @method static \App\Enums\PersonPositionEnum TEMPORARY_MANAGER() - ВРИО
 * @method static \App\Enums\PersonPositionEnum HEAD_DOCTOR() - Главный врач
 * @method static \App\Enums\PersonPositionEnum OTHER() - Иное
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
