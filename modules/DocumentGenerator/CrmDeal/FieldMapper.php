<?php

namespace Modules\DocumentGenerator\CrmDeal;

use App\Enums\Document\DocumentTypeEnum;
use App\Helper\FormatterHelper;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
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
            /** Наша организация */
            FieldEnum::ORGANIZATION_FULL_NAME->value => $this->deal->organization->entity->full_name ?? '',
            FieldEnum::ORGANIZATION_SHORT_NAME->value => $this->deal->organization->entity->short_name ?? '',
            FieldEnum::ORGANIZATION_ADDRESS->value => $this->deal->organization->entity->address ?? '',
            FieldEnum::ORGANIZATION_ADDRESS_TEXT->value => $this->getOrganizationAddressText(),
            FieldEnum::ORGANIZATION_INN->value => $this->deal->organization->entity->inn ?? '',
            FieldEnum::ORGANIZATION_KPP->value => $this->deal->organization->entity->kpp ?? '',
            FieldEnum::ORGANIZATION_KPP_TEXT->value => $this->getOrganizationKppText(),
            FieldEnum::ORGANIZATION_OGRN->value => $this->deal->organization->entity->ogrn ?? '',
            FieldEnum::ORGANIZATION_OGRN_TEXT->value => $this->getOrganizationOgrnText(),
            FieldEnum::ORGANIZATION_DIRECTOR_POWER_DOCUMENT->value => $this->deal->organization->entity->director->power_document ?? '',
            FieldEnum::ORGANIZATION_DIRECTOR_POWER_DOCUMENT_ROD->value => $this->getOrganizationDirectorPowerDocumentRodText(),
            FieldEnum::ORGANIZATION_DIRECTOR_POSITION->value => $this->deal->organization->entity->director->position ?? '',
            FieldEnum::ORGANIZATION_DIRECTOR_POSITION_ROD->value => $this->getOrganizationDirectorPositionRod(),
            FieldEnum::ORGANIZATION_DIRECTOR_FIO->value => $this->deal->organization->entity->director
                ? $this->deal->organization->entity->director->getFullName()
                : '',
            FieldEnum::ORGANIZATION_DIRECTOR_FIO_ROD->value => $this->getOrganizationDirectorFioRod(),
            FieldEnum::ORGANIZATION_DIRECTOR_SHORT_FIO->value => $this->deal->organization->entity->director
                ? FormatterHelper::shortenFullName($this->deal->organization->entity->director->getFullName())
                : '',
            FieldEnum::ORGANIZATION_ACCOUNTANT_FIO->value => $this->deal->organization->entity->accountant->person->getFullNameAttribute() ?? '',
            FieldEnum::ORGANIZATION_DIRECTOR_ROD_TEXT->value => $this->getOrganizationDirectorRodText(),
            FieldEnum::ORGANIZATION_SIGNER->value => $this->getOrganizationSigner(),
            FieldEnum::ORGANIZATION_ACCOUNTANT_SHORT_FIO->value => FormatterHelper::shortenFullName(
                ($this->deal->organization->entity->accountant ?? null) ?
                    $this->deal->organization->entity->accountant->person->getFullNameAttribute()
                    : ''
            ),
            FieldEnum::ORGANIZATION_EMAIL->value => $this->deal->organization->entity->contact_email ?? '',
            FieldEnum::ORGANIZATION_PHONE->value => $this->deal->organization->entity->contact_phone ?? '',
            FieldEnum::ORGANIZATION_BANK_BIK->value => $this->deal->organization->entity->bank_bik ?? '',
            FieldEnum::ORGANIZATION_BANK_NAME->value => $this->deal->organization->entity->bank_name ?? '',
            FieldEnum::ORGANIZATION_BANK_ACCOUNT_NUMBER->value => $this->deal->organization->entity->bank_account_number ?? '',
            FieldEnum::ORGANIZATION_BANK_CORRESPONDENT_ACCOUNT->value => $this->deal->organization->entity->bank_correspondent_account ?? '',

            /** Клиент */
            FieldEnum::CLIENT_FULL_NAME->value => $this->deal->company->entity->full_name ?? '',
            FieldEnum::CLIENT_SHORT_NAME->value => $this->deal->company->entity->short_name ?? '',
            FieldEnum::CLIENT_ADDRESS->value => $this->deal->company->entity->address ?? '',
            FieldEnum::CLIENT_INN->value => $this->deal->company->entity->inn ?? '',
            FieldEnum::CLIENT_OGRN->value => $this->deal->company->entity->ogrn ?? '',
            FieldEnum::CLIENT_KPP->value => $this->deal->company->entity->kpp ?? '',
            FieldEnum::CLIENT_DIRECTOR_POWER_DOCUMENT->value => $this->deal->company->entity->director->power_document ?? '',
            FieldEnum::CLIENT_DIRECTOR_POWER_DOCUMENT_ROD->value => FormatterHelper::inflect($this->deal->company->entity->director->power_document ?? ''),
            FieldEnum::CLIENT_DIRECTOR_POSITION->value => $this->deal->company->entity->director->position ?? '',
            FieldEnum::CLIENT_DIRECTOR_POSITION_ROD->value => FormatterHelper::inflect($this->deal->company->entity->director->position ?? ''),
            FieldEnum::CLIENT_DIRECTOR_FIO->value => $this->deal->company->entity->director
                ? $this->deal->company->entity->director->getFullName()
                : '',
            FieldEnum::CLIENT_DIRECTOR_FIO_ROD->value => $this->deal->company->entity->director
                ? FormatterHelper::inflect($this->deal->company->entity->director->getFullName())
                : '',
            FieldEnum::CLIENT_DIRECTOR_SHORT_FIO->value => $this->deal->company->entity->director
                ? FormatterHelper::shortenFullName($this->deal->company->entity->director->getFullName())
                : '',
            FieldEnum::CLIENT_EMAIL->value => $this->deal->company->entity->contact_email ?? '',
            FieldEnum::CLIENT_PHONE->value => $this->deal->company->entity->contact_phone ?? '',
            FieldEnum::CLIENT_BANK_BIK->value => $this->deal->company->entity->bank_bik ?? '',
            FieldEnum::CLIENT_BANK_NAME->value => $this->deal->company->entity->bank_name ?? '',
            FieldEnum::CLIENT_BANK_ACCOUNT_NUMBER->value => $this->deal->company->entity->bank_account_number ?? '',
            FieldEnum::CLIENT_BANK_CORRESPONDENT_ACCOUNT->value => $this->deal->company->entity->bank_correspondent_account ?? '',

            /** Заказчик */
            FieldEnum::CUSTOMER_FULL_NAME->value => $this->deal->customer->full_name ?? '',
            FieldEnum::CUSTOMER_SHORT_NAME->value => $this->deal->customer->short_name ?? '',
            FieldEnum::CUSTOMER_ADDRESS->value => $this->deal->customer->address ?? '',
            FieldEnum::CUSTOMER_INN->value => $this->deal->customer->inn ?? '',
            FieldEnum::CUSTOMER_OGRN->value => $this->deal->customer->ogrn ?? '',
            FieldEnum::CUSTOMER_KPP->value => $this->deal->customer->kpp ?? '',
            FieldEnum::CUSTOMER_DIRECTOR_POWER_DOCUMENT->value => $this->deal->customer->director->power_document ?? '',
            FieldEnum::CUSTOMER_DIRECTOR_POWER_DOCUMENT_ROD->value => FormatterHelper::inflect($this->deal->customer->director->power_document ?? ''),
            FieldEnum::CUSTOMER_DIRECTOR_POSITION->value => $this->deal->customer->director->position ?? '',
            FieldEnum::CUSTOMER_DIRECTOR_POSITION_ROD->value => FormatterHelper::inflect($this->deal->customer->director->position ?? ''),
            FieldEnum::CUSTOMER_DIRECTOR_FIO->value => $this->deal->customer->director
                ? $this->deal->customer->director->getFullName()
                : '',
            FieldEnum::CUSTOMER_DIRECTOR_FIO_ROD->value => $this->deal->customer->director
                ? FormatterHelper::inflect($this->deal->customer->director->getFullName())
                : '',
            FieldEnum::CUSTOMER_DIRECTOR_SHORT_FIO->value => $this->deal->customer->director
                ? FormatterHelper::shortenFullName($this->deal->customer->director->getFullName())
                : '',
            FieldEnum::CUSTOMER_EMAIL->value => $this->deal->customer->contact_email ?? '',
            FieldEnum::CUSTOMER_PHONE->value => $this->deal->customer->contact_phone ?? '',
            FieldEnum::CUSTOMER_BANK_BIK->value => $this->deal->customer->bank_bik ?? '',
            FieldEnum::CUSTOMER_BANK_NAME->value => $this->deal->customer->bank_name ?? '',
            FieldEnum::CUSTOMER_BANK_ACCOUNT_NUMBER->value => $this->deal->customer->bank_account_number ?? '',
            FieldEnum::CUSTOMER_BANK_CORRESPONDENT_ACCOUNT->value => $this->deal->customer->bank_correspondent_account ?? '',

            /** Комиссия */
            FieldEnum::DEAL_COMMISSION_BUDGET->value => $this->deal->commission->budget ? number_format($this->deal->commission->budget, 2, '.', ' ') : '',
            FieldEnum::DEAL_COMMISSION_BUDGET_TEXT->value => $this->deal->commission->budget ? FormatterHelper::sumToText($this->deal->commission->budget) : '',
            FieldEnum::DEAL_COMMISSION_VAT->value => $this->deal->commission->vat ? number_format($this->deal->commission->vat, 0, '.', ' ') : '',
            FieldEnum::DEAL_COMMISSION_VAT_SUM->value => $this->deal->commission->vat_sum ? number_format($this->deal->commission->vat_sum, 2, '.', ' ') : '',
            FieldEnum::DEAL_COMMISSION_VAT_SUM_TEXT->value => $this->deal->commission->vat_sum ? FormatterHelper::sumToText($this->deal->commission->vat_sum) : '',
            FieldEnum::DEAL_COMMISSION_PRICE->value => $this->deal->commission->price ? number_format($this->deal->commission->price, 2, '.', ' ') : '',

            /** Данные по сделке */
            FieldEnum::EXEC_SUM->value => $this->deal->exec_sum ? number_format($this->deal->exec_sum, 2, '.', ' ') : '',
            FieldEnum::EXEC_SUM_TEXT->value => $this->deal->exec_sum ? FormatterHelper::sumToText($this->deal->exec_sum) : '',
            FieldEnum::WARRANTY_END_DATE->value => $this->deal->warranty_end_date ? $this->deal->warranty_end_date->format('d.m.Y') : '',
            FieldEnum::PROCUREMENT_OBJECT->value => $this->deal->procurement_object ?? '',
            FieldEnum::PURCHASE_NUMBER->value => $this->deal->purchase_number ?? '',
            FieldEnum::BENEFICIARY_FULL_NAME->value => $this->deal->beneficiary->full_name ?? '',
            FieldEnum::BENEFICIARY_SHORT_NAME->value => $this->deal->beneficiary->short_name ?? '',
            FieldEnum::ISSUED_CHANNEL->value => $this->deal->issued_bank ?? '',
            FieldEnum::PRODUCT_TYPE->value => $this->deal->product_type ? $this->deal->product_type->getTitle() : '',

            /** Данные других документов */
            FieldEnum::CONTRACT_NUMBER->value => $this->getDocumentNumber(DocumentTypeEnum::CONTRACT) ?? '',
            FieldEnum::CONTRACT_DATE->value => $this->getDocumentDate(DocumentTypeEnum::CONTRACT) ?? '',
            FieldEnum::CONTRACT_DATE_FULL_TEXT->value => $this->getDocumentDateFullText(DocumentTypeEnum::CONTRACT) ?? '',
            FieldEnum::INVOICE_NUMBER->value => $this->getDocumentNumber(DocumentTypeEnum::INVOICE) ?? '',
            FieldEnum::INVOICE_DATE->value => $this->getDocumentDate(DocumentTypeEnum::INVOICE) ?? '',
            FieldEnum::INVOICE_DATE_FULL_TEXT->value => $this->getDocumentDateFullText(DocumentTypeEnum::INVOICE) ?? '',
            FieldEnum::ACT_NUMBER->value => $this->getDocumentNumber(DocumentTypeEnum::ACT) ?? '',
            FieldEnum::ACT_DATE->value => $this->getDocumentDate(DocumentTypeEnum::ACT) ?? '',
            FieldEnum::ACCOUNT_NUMBER->value => $this->getDocumentNumber(DocumentTypeEnum::ACCOUNT) ?? '',
            FieldEnum::ACCOUNT_DATE->value => $this->getDocumentDate(DocumentTypeEnum::ACCOUNT) ?? '',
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
     * @return int|null
     */
    private function getDocumentNumber(DocumentTypeEnum $type): int|string|null
    {
        if ($this->deal->is_framework_agreement) {
            return $this->deal->framework_agreement_number;
        }
        return $this->getDocument($type)->number ?? null;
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
     * @return string|null
     */
    private function getDocumentDate(DocumentTypeEnum $type): string|null
    {
        if ($this->deal->is_framework_agreement) {
            $date = $this->deal->framework_agreement_date;
            return empty($date) ? null : Carbon::parse($date)->format('d.m.Y');
        }
        $date = $this->getDocument($type)->date ?? null;
        return empty($date) ? null : Carbon::parse($date)->format('d.m.Y');
    }

    /**
     * @param DocumentTypeEnum $type
     *
     * @return string|null
     */
    private function getDocumentDateFullText(DocumentTypeEnum $type): string|null
    {
        if ($this->deal->is_framework_agreement) {
            $date = $this->deal->framework_agreement_date;
            return empty($date) ? null : FormatterHelper::fullTextDate($date);
        }
        $date = $this->getDocument($type)->date ?? null;
        return empty($date) ? null : FormatterHelper::fullTextDate($date);
    }

    private function getOrganizationDirectorPositionRod(): string
    {
        return FormatterHelper::inflect($this->deal->organization->entity->director->position ?? '');
    }

    private function getOrganizationDirectorFioRod(): string
    {
        return $this->deal->organization->entity->director
            ? FormatterHelper::inflect($this->deal->organization->entity->director->getFullName())
            : '';
    }

    /**
     * Текст "в лице Директора Иванова Ивана Ивановича, " для ЮЛ
     * И пустой текст для ИП
     *
     * @return string
     */
    private function getOrganizationDirectorRodText(): string
    {
        if ($this->deal->organization->entity->isIp()) {
            return '';
        }
        return 'в лице '
            . $this->getOrganizationDirectorPositionRod()
            . ' ' . $this->getOrganizationDirectorFioRod() . ', ';
    }

    /**
     * Текст "Устава" для ЮЛ
     * И "ОГРНИП №000000000000000" текст для ИП
     *
     * @return string
     */
    private function getOrganizationDirectorPowerDocumentRodText(): string
    {
        if ($this->deal->organization->entity->isIp()) {
            return "ОГРНИП № " . ($this->deal->organization->entity->ogrn ?? '');
        }
        return FormatterHelper::inflect($this->deal->organization->entity->director->power_document ?? '');
    }

    /**
     * Текст "КПП 000000000" для ЮЛ
     * И пустой текст текст для ИП
     *
     * @return string
     */
    private function getOrganizationKppText(): string
    {
        if ($this->deal->organization->entity->isIp()) {
            return '';
        }
        return "КПП " . ($this->deal->organization->entity->kpp ?? '');
    }

    /**
     * Текст "ОГРН 000000000" для ЮЛ
     * И "ОГРНИП 000000000000000" текст для ИП
     *
     * @return string
     */
    private function getOrganizationOgrnText(): string
    {
        $ogrn = $this->deal->organization->entity->ogrn ?? '';
        if ($this->deal->organization->entity->isIp()) {
            return "ОГРНИП $ogrn";
        }
        return "ОГРН $ogrn";
    }

    /**
     * Текст "Юридический адрес: ..." для ЮЛ
     * И "Адрес регистрации: ..." текст для ИП
     *
     * @return string
     */
    private function getOrganizationAddressText(): string
    {
        $address = $this->deal->organization->entity->address ?? '';
        if ($this->deal->organization->entity->isIp()) {
            return "Адрес регистрации: $address";
        }
        return "Юридический адрес: $address";
    }

    private function getOrganizationSigner(): string
    {
        if ($this->deal->organization->entity->isIp()) {
            return $this->deal->organization->entity->director->position
                . "<w:br />"
                . ($this->deal->organization->entity->director
                    ? $this->deal->organization->entity->director->getFullName()
                    : '');
        }
        return $this->deal->organization->entity->director->position
            . "<w:br />" . $this->deal->organization->entity->short_name;
    }
}
