<?php

declare(strict_types=1);

namespace App\Enums\Document;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;
use Modules\DocumentGenerator\CrmDeal\CrmDealDocxGenerator;
use Modules\DocumentGenerator\CrmDeal\InvoiceXmlGenerator;

/**
 * Class DocumentGeneratorEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum DocumentGeneratorEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case CRM_DEAL_DOCX = CrmDealDocxGenerator::class;
    case CRM_DEAL_XML = InvoiceXmlGenerator::class;

    public function getTitle(): string
    {
        return match ($this) {
            DocumentGeneratorEnum::CRM_DEAL_DOCX => 'Бух. документы по сделке в формате .docx',
            DocumentGeneratorEnum::CRM_DEAL_XML => 'Бух. документы по сделке в формате .xml',
        };
    }
}
