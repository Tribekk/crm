<?php

namespace App\Enums;

use Illuminate\Support\Facades\Log;
use MyCLabs\Enum\Enum;

/**
 * Состояния доставки
 *
 * Class DeliveryStateEnum
 *
 * @method static DeliveryStateEnum NOT_REQUESTED() Не заказана доставка
 * @method static DeliveryStateEnum NEED_NOT() Доставка не нужна
 * @method static DeliveryStateEnum REQUESTED() Доставка запрошена
 * @method static DeliveryStateEnum SENT() Отгружено
 *
 * @package App\Enums
 */
class DeliveryStateEnum extends Enum
{
    /** @var int Не заказана доставка */
    public const NOT_REQUESTED = 'NOT_REQUESTED';
    
    /** @var int Доставка не нужна */
    public const NEED_NOT = 'NEED_NOT';
    
    /** @var int Доставка запрошена */
    public const REQUESTED = 'REQUESTED';
    
    /** @var int Отправлено */
    public const SENT = 'SENT';
    
    public static $numericValues = [
        self::NOT_REQUESTED => 0,
        self::NEED_NOT => 1,
        self::REQUESTED => 2,
        self::SENT => 3,
    ];

    /**
     * @param int $value
     * 
     * @return self
     */
    public static function fromNumeric($value): self
    {
        $key = array_search(intval($value), static::$numericValues);

        return self::$key();
    }

    /**
     * @return int
     */
    public function toNumeric(): int
    {
        $key = $this->getKey();

        return static::$numericValues[$key]; 
    }

}
