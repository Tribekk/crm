<?php

declare(strict_types=1);

namespace App\Enums\Sipuni;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class SipuniEventEnum
 *
 * @package App\Enums\Sipuni
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum SipuniEventEnum: int implements PlainValuesInterface
{
    use EnumPlainValues;

    case CALL = 1;
    case HANG_UP = 2;
    case ANSWER = 3;
    case SECONDARY_HANG_UP = 4;

    public function getTitle(): string
    {
        return match ($this) {
            SipuniEventEnum::CALL => 'Начало звонка',
            SipuniEventEnum::HANG_UP => 'Окончание звонка',
            SipuniEventEnum::ANSWER => 'Ответ на вызов',
            SipuniEventEnum::SECONDARY_HANG_UP => 'Промежуточное завершение вызова',
        };
    }
}
