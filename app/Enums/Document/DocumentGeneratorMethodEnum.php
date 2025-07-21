<?php

declare(strict_types=1);

namespace App\Enums\Document;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class DocumentGeneratorMethodEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum DocumentGeneratorMethodEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case AUTO = 'AUTO';
    case MANUALLY = 'MANUALLY';
    case AFTER = 'AFTER';

    public function getTitle(): string
    {
        return match ($this) {
            DocumentGeneratorMethodEnum::AUTO => 'Автоматически',
            DocumentGeneratorMethodEnum::MANUALLY => 'Вручную',
            DocumentGeneratorMethodEnum::AFTER => 'После генерации',
        };
    }
}
