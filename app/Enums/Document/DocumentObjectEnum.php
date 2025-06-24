<?php

declare(strict_types=1);

namespace App\Enums\Document;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class DocumentObjectEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum DocumentObjectEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case CRM_DEAL_ACCOUNTING_DOCUMENT = CrmDealAccountingDocument::class;

    public function getTitle(): string
    {
        return match ($this) {
            DocumentObjectEnum::CRM_DEAL_ACCOUNTING_DOCUMENT => 'Бух. документы по сделке',
        };
    }

    public function getGenerators(): array
    {
        return match ($this) {
            DocumentObjectEnum::CRM_DEAL_ACCOUNTING_DOCUMENT => [
                DocumentGeneratorEnum::CRM_DEAL_DOCX,
                DocumentGeneratorEnum::CRM_DEAL_XML,
            ],
        };
    }
}
