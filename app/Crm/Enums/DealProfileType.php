<?php

namespace App\Crm\Enums;

use App\Crm\Enums\Contracts\HasTitleInterface;
use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

enum DealProfileType: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case SAMORUKOVA = 'SAMORUKOVA';
    case BR = 'BR';
    case FKC = 'FKC';
    case GB = 'GB';
    case RALNIKOVA = 'RALNIKOVA';

    public function getTitle(): string
    {
        return match ($this) {
            DealProfileType::SAMORUKOVA => 'ИП Саморукова',
            DealProfileType::BR => 'БР',
            DealProfileType::FKC => 'ФКЦ',
            DealProfileType::GB => 'ГБ',
            DealProfileType::RALNIKOVA => 'ИП Ральникова',
        };
    }
}
