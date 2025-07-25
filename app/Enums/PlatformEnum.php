<?php

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum PlatformEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;
    case YOFIN = 'YOFIN';
    case TENDERTECH = 'TENDERTECH';

    public function getTitle(): string
    {
        return match ($this) {
            PlatformEnum::YOFIN => 'YoFIN',
            PlatformEnum::TENDERTECH => 'Тендертех',
        };
    }
}
