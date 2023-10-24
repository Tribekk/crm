<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class LogFilingEnum
 * Статусы создания в банке
 *
 * @method static LogFilingEnum REFUSAL() Отказ
 * @method static LogFilingEnum SUCCESS() Успешно
 * @method static LogFilingEnum SERVER_ERROR() Ошибка создания на хосте
 * @method static LogFilingEnum VALIDATION_ERROR() Ошибка валидации
 *
 * @method static LogFilingEnum from($value)
 * 
 * @package App\Enums
 */
class LogFilingEnum extends Enum
{
    private const REFUSAL = 0;
    private const SUCCESS = 1;
    private const SERVER_ERROR = 2;
    private const VALIDATION_ERROR = 3;
}
