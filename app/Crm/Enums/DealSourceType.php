<?php

namespace App\Crm\Enums;

use App\Crm\Enums\Contracts\HasTitleInterface;
use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

enum DealSourceType: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case AGENTS = 'AGENTS';
    case DIRECT = 'DIRECT';
    case ENTRY = 'ENTRY';
    case COLD_DIAL = 'COLD_DIAL';
    case RECOMMENDATIONS = 'RECOMMENDATIONS';
    case TS = 'TS';

    public function getTitle(): string
    {
        return match ($this) {
            DealSourceType::AGENTS => 'Агенты',
            DealSourceType::DIRECT => 'Прямой',
            DealSourceType::ENTRY => 'Вход',
            DealSourceType::COLD_DIAL => 'Холодный обзвон',
            DealSourceType::RECOMMENDATIONS => 'Рекомендации',
            DealSourceType::TS => 'ТС',
        };
    }
}
