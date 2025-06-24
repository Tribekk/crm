<?php

declare(strict_types=1);

namespace App\Enums\Document;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class DocumentPackageEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum DocumentPackageEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case EXTENDED = 'EXTENDED';
    case SIMPLE = 'SIMPLE';
    case CREDIT = 'CREDIT';
    case CLIENT = 'CLIENT';

    public function getTitle(): string
    {
        return match ($this) {
            DocumentPackageEnum::EXTENDED => 'Расширенный',
            DocumentPackageEnum::SIMPLE => 'Упрощенный',
            DocumentPackageEnum::CREDIT => 'Кредит',
            DocumentPackageEnum::CLIENT => 'С клиентом',
        };
    }
}
