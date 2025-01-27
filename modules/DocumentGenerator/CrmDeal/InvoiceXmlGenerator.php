<?php

namespace Modules\DocumentGenerator\CrmDeal;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealAccountingDocument;
use App\Enums\DocumentTypeEnum;
use App\Models\DocumentGenerator;
use Carbon\Carbon;
use Modules\DocumentGenerator\BaseXmlGenerator;

class InvoiceXmlGenerator extends BaseXmlGenerator
{
    public function __construct(
        protected DocumentGenerator $template,
        protected CrmDeal           $deal
    )
    {
        parent::__construct($template);
    }

    /**
     * @return self
     */
    public function generate(): static
    {
        $this->content = '<?xml version="1.0" encoding="windows-1251" ?>
<Файл ВерсПрог="1.0" ВерсФорм="5.01" ИдФайл="ON_NSCHFDOPPR_2BE96282c64a96f11e18e0d5cf4fc3234f3_2BM1bafca86a13451e1aec15cf3fc3369f1_20160715_615d4da7-6f90-8c35-3cf0-5a2234wedba8">
  <СвУчДокОбор ИдОтпр="2BE96282c64a96f11e18e0d5cf4fc3234f3" ИдПол="2BM1bafca86a13451e1aec15cf3fc3369f1">
    <СвОЭДОтпр ИННЮЛ="7605016030" ИдЭДО="2BE" НаимОрг="ООО &quot;Компания &quot;Тензор&quot;"/>
  </СвУчДокОбор>

  <Документ ВремИнфПр="' . $this->getCurrentTime() . '" ДатаИнфПр="' . $this->getCurrentDate() . '" КНД="1115131" НаимЭконСубСост="' . $this->getOrganizationFullName() . '" Функция="СЧФ">
    <СвСчФакт ДатаСчФ="' . $this->getDocumentDate(DocumentTypeEnum::INVOICE) . '" КодОКВ="643" НомерСчФ="' . $this->getDocumentNumber(DocumentTypeEnum::INVOICE) . '">
      <СвПрод>
        <ИдСв>
          <СвЮЛУч ИННЮЛ="' . $this->getOrganizationInn() . '" КПП="' . $this->getOrganizationKpp() . '" НаимОрг="' . $this->getOrganizationFullName() . '"/>
        </ИдСв>
        <Адрес>
          <АдрРФ КодРегион="' . $this->getOrganizationRegionCode() . '"/>
        </Адрес>
      </СвПрод>
      <ГрузОт>
        <ОнЖе>он же</ОнЖе>
      </ГрузОт>
      <ГрузПолуч>
        <ИдСв>
          <СвЮЛУч ИННЮЛ="' . $this->getClientInn() . '" КПП="' . $this->getClientKpp() . '" НаимОрг="' . $this->getClientFullName() . '"/>
        </ИдСв>
        <Адрес>
          <АдрРФ КодРегион="' . $this->getClientRegionCode() . '"/>
        </Адрес>
      </ГрузПолуч>
      ' . $this->getAccount() . '
      <СвПокуп>
        <ИдСв>
          <СвЮЛУч ИННЮЛ="' . $this->getClientInn() . '" КПП="' . $this->getClientKpp() . '" НаимОрг="' . $this->getClientShortName() . '"/>
        </ИдСв>
        <Адрес>
          <АдрРФ КодРегион="' . $this->getClientRegionCode() . '"/>
        </Адрес>
      </СвПокуп>
    </СвСчФакт>
    <ТаблСчФакт>
      <СведТов КолТов="1.000" НаимТов="' . $this->getName() . '" НалСт="' . $this->getDealCommissionVat() . '%" НомСтр="1" ОКЕИ_Тов="796" СтТовБезНДС="' . $this->getDealCommissionPrice() . '" СтТовУчНал="' . $this->getDealCommissionBudget() . '" ЦенаТов="' . $this->getDealCommissionPrice() . '">
        <Акциз>
          <БезАкциз>без акциза</БезАкциз>
        </Акциз>
        <СумНал>
          <СумНал>' . $this->getDealCommissionVatSum() . '</СумНал>
        </СумНал>
      </СведТов>
      <ВсегоОпл СтТовБезНДСВсего="' . $this->getDealCommissionPrice() . '" СтТовУчНалВсего="' . $this->getDealCommissionBudget() . '">
        <СумНалВсего>
          <СумНал>' . $this->getDealCommissionVatSum() . '</СумНал>
        </СумНалВсего>
      </ВсегоОпл>
    </ТаблСчФакт>
    <Подписант ОблПолн="2" ОснПолн="Должностные обязанности" Статус="1">
      <ЮЛ Должн="' . $this->getOrganizationDirectorPosition() . '" ИННЮЛ="' . $this->getOrganizationInn() . '" НаимОрг="' . $this->getOrganizationShortName() . '">
        <ФИО Имя="' . $this->getOrganizationDirectorFirstname() . '" Отчество="' . $this->getOrganizationDirectorMiddlename() . '" Фамилия="' . $this->getOrganizationDirectorLastname() . '"/>
      </ЮЛ>
    </Подписант>
  </Документ>

</Файл>
';
        return $this;
    }

    public function save(string $path): void
    {
        $this->content = iconv('utf-8', 'windows-1251', $this->content);
        parent::save($path);
    }

    /**
     * Время формирования файла обмена счета-фактуры (информации продавца)
     * Время в формате ЧЧ.ММ.СС
     *
     * @return string
     */
    private function getCurrentTime(): string
    {
        return Carbon::now()->format('H.i.s');
    }

    /**
     * Дата формирования файла обмена счета-фактуры (информации продавца)
     * Дата в формате ДД.ММ.ГГГГ
     *
     * @return string
     */
    private function getCurrentDate(): string
    {
        return Carbon::now()->format('d.m.Y');
    }

    /**
     * Наименование экономического субъекта - составителя файла обмена счета-фактуры (информации продавца)
     * @return string
     */
    private function getOrganizationFullName(): string
    {
        return htmlspecialchars($this->deal->organization->entity->full_name ?? '');
    }

    /**
     * Краткое наименование экономического субъекта - составителя файла обмена счета-фактуры (информации продавца)
     * @return string
     */
    private function getOrganizationShortName(): string
    {
        return htmlspecialchars($this->deal->organization->entity->short_name ?? '');
    }

    /**
     * ИНН составителя файла обмена счета-фактуры (информации продавца)
     * @return string
     */
    private function getOrganizationInn(): string
    {
        return $this->deal->organization->entity->inn ?? '';
    }

    /**
     * КПП составителя файла обмена счета-фактуры (информации продавца)
     * @return string
     */
    private function getOrganizationKpp(): string
    {
        return $this->deal->organization->entity->kpp ?? '';
    }

    /**
     * КПП составителя файла обмена счета-фактуры (информации продавца)
     * @return string
     */
    private function getOrganizationRegionCode(): string
    {
        return $this->deal->organization->entity->region_code ?? '';
    }

    /**
     * Должность директора
     *
     * @return string
     */
    private function getOrganizationDirectorPosition(): string
    {
        return $this->deal->organization->entity->director->position ?? '';
    }

    /**
     * Имя директора
     *
     * @return string
     */
    private function getOrganizationDirectorFirstname(): string
    {
        return $this->deal->organization->entity->director->first_name ?? '';
    }

    /**
     * Фамилия директора
     *
     * @return string
     */
    private function getOrganizationDirectorLastname(): string
    {
        return $this->deal->organization->entity->director->last_name ?? '';
    }

    /**
     * Отчество директора
     *
     * @return string
     */
    private function getOrganizationDirectorMiddlename(): string
    {
        return $this->deal->organization->entity->director->middle_name ?? '';
    }

    /**
     * ИНН грузополучателя
     * @return string
     */
    private function getClientInn(): string
    {
        return $this->deal->company->entity->inn ?? '';
    }

    /**
     * КПП грузополучателя
     * @return string
     */
    private function getClientKpp(): string
    {
        return $this->deal->company->entity->kpp ?? '';
    }

    /**
     * Наименование грузополучателя
     * @return string
     */
    private function getClientFullName(): string
    {
        return htmlspecialchars($this->deal->company->entity->full_name ?? '');
    }

    /**
     * Краткое наименование грузополучателя
     * @return string
     */
    private function getClientShortName(): string
    {
        return htmlspecialchars($this->deal->company->entity->short_name ?? '');
    }

    /**
     * Код региона грузополучателя
     * @return string
     */
    private function getClientRegionCode(): string
    {
        return $this->deal->company->entity->region_code ?? '';
    }

    /**
     * @param DocumentTypeEnum $type
     *
     * @return string
     */
    private function getDocumentDate(DocumentTypeEnum $type): string
    {
        $date = $this->getDocument($type)->date ?? '';
        return empty($date) ? '' : Carbon::parse($date)->format('d.m.Y');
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
     * @return CrmDealAccountingDocument|null
     */
    private function getDocument(DocumentTypeEnum $type): ?CrmDealAccountingDocument
    {
        return $this->deal->accountingDocuments
            ->first(fn(CrmDealAccountingDocument $document) => $document->document->type === $type->value);
    }

    /**
     * @return string
     */
    private function getAccount(): string
    {
        if (!$this->getDocument(DocumentTypeEnum::ACCOUNT)) {
            return '';
        }
        return '<СвПРД ДатаПРД="' . $this->getDocumentDate(DocumentTypeEnum::ACCOUNT) . '" НомерПРД="' . $this->getDocumentNumber(DocumentTypeEnum::ACCOUNT) . '"/>';
    }

    /**
     * @return string
     */
    private function getName(): string
    {
        return 'Консалтинговые услуги по Договору №' . $this->getDocumentNumber(DocumentTypeEnum::CONTRACT) . ' от ' . $this->getDocumentDate(DocumentTypeEnum::CONTRACT) . 'г.';
    }

    /**
     * @return string
     */
    private function getDealCommissionVat(): string
    {
        return $this->deal->commission->vat ? number_format($this->deal->commission->vat, 0, '.', '') : '';
    }

    /**
     * @return string
     */
    private function getDealCommissionVatSum(): string
    {
        return $this->deal->commission->vat_sum ? number_format($this->deal->commission->vat_sum, 2, '.', '') : '';
    }

    /**
     * @return string
     */
    private function getDealCommissionPrice(): string
    {
        return $this->deal->commission->price ? number_format($this->deal->commission->price, 2, '.', '') : '';
    }

    /**
     * @return string
     */
    private function getDealCommissionBudget(): string
    {
        return $this->deal->commission->budget ? number_format($this->deal->commission->budget, 2, '.', '') : '';
    }
}
