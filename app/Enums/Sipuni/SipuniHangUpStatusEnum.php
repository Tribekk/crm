<?php

declare(strict_types=1);

namespace App\Enums\Sipuni;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class SipuniHangUpStatusEnum
 *
 * @package App\Enums\Sipuni
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum SipuniHangUpStatusEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case ANSWER  = 'ANSWER';
    case BUSY = 'BUSY';
    case NOANSWER = 'NOANSWER';
    case CANCEL = 'CANCEL';
    case CONGESTION = 'CONGESTION';
    case CHANUNAVAIL = 'CHANUNAVAIL';

    public function getTitle(): string
    {
        return match ($this) {
            SipuniHangUpStatusEnum::ANSWER => 'Вызов отвечен',
            SipuniHangUpStatusEnum::BUSY => 'Абонент занят',
            SipuniHangUpStatusEnum::NOANSWER => 'Абонент не ответил после определённого таймаута',
            SipuniHangUpStatusEnum::CANCEL => 'Вызов сброшен',
            SipuniHangUpStatusEnum::CONGESTION => 'Перегрузка сети',
            SipuniHangUpStatusEnum::CHANUNAVAIL => 'Абонент недоступен',
        };
    }
}
