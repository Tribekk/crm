<?php

namespace App\Service\Bid\Commission\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static TariffTypeEnum RUB() Указана сумма в рублях
 * @method static TariffTypeEnum PPY() Годовой процент
 * @method static TariffTypeEnum PPA() Процент от суммы
 * @method static TariffTypeEnum MIN() Минимальная комиссия
 */
class TariffTypeEnum extends Enum
{
    /** Указана сумма в рублях */
    public const RUB = 'RUB';

    /** Годовой процент (percentage per year) */
    public const PPY = 'PPY';

    /** Процент от суммы (percentage per amount) */
    public const PPA = 'PPA';

    /** Минимальная комиссия */
    public const MIN = 'MIN';
}
