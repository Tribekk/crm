<?php

namespace Modules\DocumentGenerator\CrmDeal;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealAccountingDocument;
use App\Enums\DocumentTypeEnum;
use App\Helpers\FormatterHelper;
use Carbon\Carbon;
use Modules\DocumentGenerator\BaseFieldMapper;
use Modules\DocumentGenerator\CrmDeal\Enum\FieldEnum;

class FieldMapper extends BaseFieldMapper
{
    public function __construct(
        private CrmDeal $deal
    )
    {

    }

    /**
     * @param string $field
     *
     * @return string
     */
    public function getField(string $field): string
    {
        $value = parent::getField($field);
        if (!empty($value)) {
            return $value;
        }
        return match ($field) {
            FieldEnum::ORGANIZATION_FULL_NAME->value => $this->deal->organization->entity->full_name ?? '',
            FieldEnum::ORGANIZATION_SHORT_NAME->value => $this->deal->organization->entity->short_name ?? '',
            FieldEnum::ORGANIZATION_ADDRESS->value => $this->deal->organization->entity->address ?? '',
            FieldEnum::ORGANIZATION_INN->value => $this->deal->organization->entity->inn ?? '',
            FieldEnum::ORGANIZATION_KPP->value => $this->deal->organization->entity->kpp ?? '',
            FieldEnum::ORGANIZATION_DIRECTOR_FIO->value => $this->deal->organization->entity->director->getFullNameAttribute() ?? '',
            FieldEnum::ORGANIZATION_DIRECTOR_SHORT_FIO->value => FormatterHelper::shortenFullName(
                ($this->deal->organization->entity->director ?? null) ?
                    $this->deal->organization->entity->director->getFullNameAttribute()
                    : ''
            ),
            FieldEnum::ORGANIZATION_ACCOUNTANT_FIO->value => $this->deal->organization->entity->accountant->getFullNameAttribute() ?? '',
            FieldEnum::ORGANIZATION_ACCOUNTANT_SHORT_FIO->value => FormatterHelper::shortenFullName(
                ($this->deal->organization->entity->accountant ?? null) ?
                    $this->deal->organization->entity->accountant->getFullNameAttribute()
                    : ''
            ),
            FieldEnum::CLIENT_FULL_NAME->value => $this->deal->company->entity->full_name ?? '',
            FieldEnum::CLIENT_SHORT_NAME->value => $this->deal->company->entity->short_name ?? '',
            FieldEnum::CLIENT_ADDRESS->value => $this->deal->company->entity->address ?? '',
            FieldEnum::CLIENT_INN->value => $this->deal->company->entity->inn ?? '',
            FieldEnum::CLIENT_KPP->value => $this->deal->company->entity->kpp ?? '',
            FieldEnum::DEAL_COMMISSION_BUDGET->value => $this->deal->commission->budget ? number_format($this->deal->commission->budget, 2, '.', '') : '',
            FieldEnum::DEAL_COMMISSION_VAT->value => $this->deal->commission->vat ? number_format($this->deal->commission->vat, 0, '.', '') : '',
            FieldEnum::DEAL_COMMISSION_VAT_SUM->value => $this->deal->commission->vat_sum ? number_format($this->deal->commission->vat_sum, 2, '.', '') : '',
            FieldEnum::DEAL_COMMISSION_PRICE->value => $this->deal->commission->price ? number_format($this->deal->commission->price, 2, '.', '') : '',
            FieldEnum::CONTRACT_NUMBER->value => $this->getDocumentNumber(DocumentTypeEnum::CONTRACT) ?? '',
            FieldEnum::CONTRACT_DATE->value => $this->getDocumentDate(DocumentTypeEnum::CONTRACT) ?? '',
            FieldEnum::CONTRACT_DATE_FULL_TEXT->value => $this->getDocumentDateFullText(DocumentTypeEnum::CONTRACT) ?? '',
            FieldEnum::INVOICE_NUMBER->value => $this->getDocumentNumber(DocumentTypeEnum::INVOICE) ?? '',
            FieldEnum::INVOICE_DATE->value => $this->getDocumentDate(DocumentTypeEnum::INVOICE) ?? '',
            FieldEnum::INVOICE_DATE_FULL_TEXT->value => $this->getDocumentDateFullText(DocumentTypeEnum::INVOICE) ?? '',
            default => '',
        };
    }

    /**
     * @param string $block
     *
     * @return array|null
     */
    public function getBlock(string $block): ?array
    {
        return parent::getBlock($block);
    }

    /**
     * @param DocumentTypeEnum $type
     *
     * @return CrmDealAccountingDocument|null
     */
    private function getDocument(DocumentTypeEnum $type): ?CrmDealAccountingDocument
    {
        return $this->deal->accountingDocuments
            ->first(fn(CrmDealAccountingDocument $document) => $document->document->type === $type->value);
    }

    /**
     * @param DocumentTypeEnum $type
     *
     * @return int|null
     */
    private function getDocumentNumber(DocumentTypeEnum $type): int|null
    {
        return $this->getDocument($type)->number ?? null;
    }

    /**
     * @param DocumentTypeEnum $type
     *
     * @return string|null
     */
    private function getDocumentDate(DocumentTypeEnum $type): string|null
    {
        $date = $this->getDocument($type)->created_at ?? null;
        return empty($date) ? null : Carbon::parse($date)->format('d.m.Y');
    }

    /**
     * @param DocumentTypeEnum $type
     *
     * @return string|null
     */
    private function getDocumentDateFullText(DocumentTypeEnum $type): string|null
    {
        $date = $this->getDocument($type)->created_at ?? null;
        return empty($date) ? null : FormatterHelper::fullTextDate($date);
    }
}
