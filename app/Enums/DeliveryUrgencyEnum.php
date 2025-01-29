<?php

namespace App\Enums;

/**
 * Срочность доставки
 *
 * Class DeliveryUrgencyEnum
 *
 * @method static DeliveryUrgencyEnum REGULAR() Обычная
 * @method static DeliveryUrgencyEnum HIGH() Срочная
 *
 * @package App\Enums
 */
class DeliveryUrgencyEnum extends AbstractEnum
{
    /** @var int Обычная */
    public const REGULAR = 'REGULAR';

    /** @var int Срочная */
    public const HIGH = 'HIGH';

    protected static array $texts = [
        self::REGULAR => 'Обычная',
        self::HIGH => 'Срочная',
    ];
}
