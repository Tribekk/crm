<?php

namespace App\Crm\Enums;

use App\Crm\Enums\Contracts\HasTitleInterface;
use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

/**
 * Class DealProductPurpose
 *
 * Типы продукта
 *
 * @package App\Crm\Enums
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

    public function getTitle(): string
    {
        return match ($this) {
            DealProductPurpose::EXECUTION => 'Исполнение',
            DealProductPurpose::EXECUTION_ADVANCE => 'Исполнение и аванс',
            DealProductPurpose::ADVANCE => 'Возврат аванса',
            DealProductPurpose::WARRANTY => 'ГО',
        };
    }
}
