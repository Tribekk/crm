<?php

declare(strict_types=1);

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class DocumentTypeEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum ExtensionEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case DOCX = 'docx';
    case XLSX = 'xlsx';
    case XML = 'xml';
    case PDF = 'pdf';

    public function getTitle(): string
    {
        return match ($this) {
            ExtensionEnum::DOCX => '.docx',
            ExtensionEnum::XLSX => '.xlsx',
            ExtensionEnum::XML => '.xml',
            ExtensionEnum::PDF => '.pdf',
        };
    }
}
