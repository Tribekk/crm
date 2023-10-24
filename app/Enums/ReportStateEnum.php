<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class ReportStateEnum
 *
 * @method static \App\Enums\ReportStateEnum STOP()        Процесс остановлен
 * @method static \App\Enums\ReportStateEnum PROCESS()     Идет процесс формирования данных
 * @method static \App\Enums\ReportStateEnum SUCCESS()     Процесс успешно завершен
 * @method static \App\Enums\ReportStateEnum ERROR()       Процесс завершен с ошибкой
 *
 * @package App\Enums
 */
class ReportStateEnum extends Enum
{
    /** @var int Процесс остановлен */
    private const STOP = 0;
    
    /** @var int Идет процесс */
    private const PROCESS = 1;
    
    /** @var int Процесс успешно завершен */
    private const SUCCESS = 2;
    
    /** @var int Процесс завершен с ошибкой */
    private const ERROR = 3;
    
    private const TITLE = [
        0 => 'Процесс остановлен',
        1 => 'Идет процесс формирования данных',
        2 => 'Процесс успешно завершен',
        3 => 'Процесс завершен с ошибкой',
    ];
    
    /**
     * @return string
     */
    public function getText(): string
    {
        return self::TITLE[$this->getValue()];
    }
}
