<?php

namespace App\Modules\Crm\Enums;

use App\Modules\Crm\Enums\Contracts\HasTitleInterface;
use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum DealSourceType: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case AGENTS = 'AGENTS';
    case DIRECT = 'DIRECT';
    case ENTRY = 'ENTRY';
    case ENTRY_22 = 'ENTRY_22';
    case COLD_DIAL = 'COLD_DIAL';
    case RECOMMENDATIONS = 'RECOMMENDATIONS';
    case TS = 'TS';
    case AGENTS_ROP = 'AGENTS_ROP';
    case TS_ROP = 'TS_ROP';
    case RECOMMENDATIONS_ROP = 'RECOMMENDATIONS_ROP';
    case DIRECT_ROP = 'DIRECT_ROP';

    public function getTitle(): string
    {
        return match ($this) {
            DealSourceType::AGENTS => 'Агенты',
            DealSourceType::DIRECT => 'Прямой',
            DealSourceType::ENTRY => 'Вход',
            DealSourceType::ENTRY_22 => 'Вход до 2022',
            DealSourceType::COLD_DIAL => 'Холодный обзвон',
            DealSourceType::RECOMMENDATIONS => 'Рекомендации',
            DealSourceType::TS => 'ТС',
            DealSourceType::AGENTS_ROP => 'Агент РОП',
            DealSourceType::TS_ROP => 'ТС РОП',
            DealSourceType::RECOMMENDATIONS_ROP => 'Рекомендации РОП',
            DealSourceType::DIRECT_ROP => 'Прямой РОП',
        };
    }
}
