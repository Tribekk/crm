<?php

declare(strict_types=1);

namespace App\Enums\Document;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class DocumentTypeEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum DocumentTypeEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case CONTRACT = 'CONTRACT';
    case ACT = 'ACT';
    case ACCOUNT = 'ACCOUNT';
    case INVOICE = 'INVOICE';

    public function getTitle(): string
    {
        return match ($this) {
            DocumentTypeEnum::CONTRACT => 'Договор',
            DocumentTypeEnum::ACT => 'Акт',
            DocumentTypeEnum::ACCOUNT => 'Счет',
            DocumentTypeEnum::INVOICE => 'Счет-фактура',
        };
    }
}
