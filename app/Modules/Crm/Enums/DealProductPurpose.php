<?php

namespace App\Modules\Crm\Enums;

use App\Modules\Crm\Enums\Contracts\HasTitleInterface;
use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class DealProductPurpose
 *
 * Типы продукта
 *
 * @package App\Modules\Crm\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum DealProductPurpose: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case EXECUTION = 'EXECUTION';
    case EXECUTION_ADVANCE = 'EXECUTION_ADVANCE';
    case ADVANCE = 'ADVANCE';
    case WARRANTY = 'WARRANTY';
    case ENSURING = 'ENSURING';
    case POSTPONEMENT = 'POSTPONEMENT';

    public function getTitle(): string
    {
        return match ($this) {
            DealProductPurpose::EXECUTION => 'Исполнение',
            DealProductPurpose::EXECUTION_ADVANCE => 'Исполнение и аванс',
            DealProductPurpose::ADVANCE => 'Возврат аванса',
            DealProductPurpose::WARRANTY => 'ГО',
            DealProductPurpose::ENSURING => 'Обеспечение участия',
            DealProductPurpose::POSTPONEMENT => 'Отсрочка платежа',
        };
    }
}
