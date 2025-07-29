<?php

namespace Modules\DocumentGenerator\CrmDeal;

use App\Enums\Document\DocumentTypeEnum;
use App\Models\DocumentGenerator;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
use Carbon\Carbon;
use Modules\DocumentGenerator\BaseXmlGenerator;
use Ramsey\Uuid\Uuid;

class InvoiceXmlGenerator extends BaseXmlGenerator
{
    private const PREFIX = 'ON_NSCHFDOPPR';
    private const SENDER_ID = '2BM-9701169724-770101001-202102160956081242837';
    private const RECIPIENT_ID = '2BM-9702013818-770201001-202002100826112767679';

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
<Файл ВерсПрог="1.0" ВерсФорм="5.03" ИдФайл="' . $this->getId() . '">
  <СвУчДокОбор ИдОтпр="' . $this->getSenderId() . '" ИдПол="' . $this->getRecipientId() . '">
    <СвОЭДОтпр ИННЮЛ="6663003127" ИдЭДО="2BM" НаимОрг="АО &quot;ПФ &quot;СКБ Контур&quot;"/>
  </СвУчДокОбор>
  <Документ ВремИнфПр="' . $this->getCurrentTime() . '" ДатаИнфПр="' . $this->getCurrentDate() . '" КНД="1115131" НаимЭконСубСост="' . $this->getOrganizationFullName() . '" Функция="СЧФ">
    <СвСчФакт ДатаДок="' . $this->getDocumentDate(DocumentTypeEnum::INVOICE) . '" КодОКВ="643" НомерДок="' . $this->getDocumentNumber(DocumentTypeEnum::INVOICE) . '">
      <СвПрод>
        <ИдСв>
          <СвЮЛУч ИННЮЛ="' . $this->getOrganizationInn() . '" КПП="' . $this->getOrganizationKpp() . '" НаимОрг="' . $this->getOrganizationFullName() . '"/>
        </ИдСв>
        <Адрес>
          <АдрРФ '
            . $this->getOrganizationPostalCode()
            . $this->getOrganizationRegionCode()
            . $this->getOrganizationRegion()
            . $this->getOrganizationArea()
            . $this->getOrganizationCity()
            . $this->getOrganizationSettlement()
            . $this->getOrganizationStreet()
            . $this->getOrganizationHouse()
            . $this->getOrganizationBlock()
            . $this->getOrganizationRoom() . '/>
        </Адрес>
      </СвПрод>
      <ДокПодтвОтгрНом РеквНаимДок="Акт-отчет" РеквНомерДок="' . $this->getDocumentNumber(DocumentTypeEnum::ACT) . '" РеквДатаДок="' . $this->getDocumentDate(DocumentTypeEnum::ACT) . '"/>
      <СвПокуп>
        <ИдСв>
          <СвЮЛУч ИННЮЛ="' . $this->getCustomerInn() . '" КПП="' . $this->getCustomerKpp() . '" НаимОрг="' . $this->getCustomerShortName() . '"/>
        </ИдСв>
        <Адрес>
          <АдрРФ '
            . $this->getCustomerPostalCode()
            . $this->getCustomerRegionCode()
            . $this->getCustomerRegion()
            . $this->getCustomerArea()
            . $this->getCustomerCity()
            . $this->getCustomerSettlement()
            . $this->getCustomerStreet()
            . $this->getCustomerHouse()
            . $this->getCustomerBlock()
            . $this->getCustomerRoom() . '/>
        </Адрес>
      </СвПокуп>
      <ДенИзм КодОКВ="643" НаимОКВ="Российский рубль"/>
    </СвСчФакт>
    <ТаблСчФакт>
      <СведТов НомСтр="1" НалСт="' . $this->getDealCommissionVat() . '%"  НаимТов="' . $this->getName() . '" СтТовБезНДС="' . $this->getDealCommissionPrice() . '" СтТовУчНал="' . $this->getDealCommissionBudget() . '">
        <ДопСведТов ПрТовРаб="3"/>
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
    <Подписант СпосПодтПолном="1" Должн="' . $this->getOrganizationDirectorPosition() . '">
      <ФИО Фамилия="' . $this->getOrganizationDirectorLastname()
            . '" Имя="' . $this->getOrganizationDirectorFirstname()
            . '" Отчество="' . $this->getOrganizationDirectorMiddlename() . '" />
    </Подписант>
  </Документ>

</Файл>
';
        return $this;
    }

    /**
     * ИД документа
     *
     * @return string
     */
    private function getId(): string
    {
        return 'ON_NSCHFDOPPR_' . $this->getRecipientId()
            . '_' . $this->getSenderId()
            . '_' . Carbon::now()->format('Ymd')
            . '_' . Uuid::uuid7()->toString();
    }

    /**
     * ИД получателя
     *
     * @return string
     */
    private function getRecipientId(): string
    {
        return self::RECIPIENT_ID;
    }

    /**
     * ИД отправителя
     *
     * @return string
     */
    private function getSenderId(): string
    {
        return self::SENDER_ID;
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
     * @return string
     */
    private function getOrganizationPostalCode(): string
    {
        return empty($this->deal->organization->entity->addressData->postal_code)
            ? ''
            : " Индекс=\"{$this->deal->organization->entity->addressData->postal_code}\"";
    }

    /**
     * @return string
     */
    private function getOrganizationRegionCode(): string
    {
        return empty($this->deal->organization->entity->region_code)
            ? ''
            : " КодРегион=\"{$this->deal->organization->entity->region_code}\"";
    }

    /**
     * @return string
     */
    private function getOrganizationRegion(): string
    {
        return empty($this->deal->organization->entity->addressData->region_with_type)
            ? ''
            : " НаимРегион=\"{$this->deal->organization->entity->addressData->region_with_type}\"";
    }

    /**
     * @return string
     */
    private function getOrganizationArea(): string
    {
        return empty($this->deal->organization->entity->addressData->area_with_type)
            ? ''
            : " Район=\"{$this->deal->organization->entity->addressData->area_with_type}\"";
    }

    /**
     * @return string
     */
    private function getOrganizationCity(): string
    {
        return empty($this->deal->organization->entity->addressData->city_with_type)
            ? ''
            : " Город=\"{$this->deal->organization->entity->addressData->city_with_type}\"";
    }

    /**
     * @return string
     */
    private function getOrganizationSettlement(): string
    {
        return empty($this->deal->organization->entity->addressData->settlement_with_type)
            ? ''
            : " НаселПункт=\"{$this->deal->organization->entity->addressData->settlement_with_type}\"";
    }

    /**
     * @return string
     */
    private function getOrganizationStreet(): string
    {
        return empty($this->deal->organization->entity->addressData->street_with_type)
            ? ''
            : " Улица=\"{$this->deal->organization->entity->addressData->street_with_type}\"";
    }

    /**
     * @return string
     */
    private function getOrganizationHouse(): string
    {
        return empty($this->deal->organization->entity->addressData->house)
            ? ''
            : " Дом=\"{$this->deal->organization->entity->addressData->house}\"";
    }

    /**
     * @return string
     */
    private function getOrganizationBlock(): string
    {
        return empty($this->deal->organization->entity->addressData->block)
            ? ''
            : " Корпус=\"{$this->deal->organization->entity->addressData->block}\"";
    }

    /**
     * @return string
     */
    private function getOrganizationRoom(): string
    {
        return !empty($this->deal->organization->entity->addressData->flat)
            ? " Кварт=\"{$this->deal->organization->entity->addressData->flat}\""
            : (!empty($this->deal->organization->entity->addressData->room)
                ? " Кварт=\"{$this->deal->organization->entity->addressData->room}\""
                : '');
    }

    /**
     * ИНН грузополучателя
     * @return string
     */
    private function getCustomerInn(): string
    {
        return $this->deal->customer->inn ?? '';
    }

    /**
     * КПП грузополучателя
     * @return string
     */
    private function getCustomerKpp(): string
    {
        return $this->deal->customer->kpp ?? '';
    }

    /**
     * Наименование грузополучателя
     * @return string
     */
    private function getCustomerFullName(): string
    {
        return htmlspecialchars($this->deal->customer->full_name ?? '');
    }

    /**
     * Код региона грузополучателя
     * @return string
     */
    private function getCustomerRegionCode(): string
    {
        return empty($this->deal->customer->region_code)
            ? ''
            : " КодРегион=\"{$this->deal->customer->region_code}\"";
    }



    /**
     * @return string
     */
    private function getCustomerRegion(): string
    {
        return empty($this->deal->customer->addressData->region_with_type)
            ? ''
            : " НаимРегион=\"{$this->deal->customer->addressData->region_with_type}\"";
    }

    /**
     * @return string
     */
    private function getCustomerArea(): string
    {
        return empty($this->deal->customer->addressData->area_with_type)
            ? ''
            : " Район=\"{$this->deal->customer->addressData->area_with_type}\"";
    }

    /**
     * @return string
     */
    private function getCustomerCity(): string
    {
        return empty($this->deal->customer->addressData->city_with_type)
            ? ''
            : " Город=\"{$this->deal->customer->addressData->city_with_type}\"";
    }

    /**
     * @return string
     */
    private function getCustomerSettlement(): string
    {
        return empty($this->deal->customer->addressData->settlement_with_type)
            ? ''
            : " НаселПункт=\"{$this->deal->customer->addressData->settlement_with_type}\"";
    }

    /**
     * @return string
     */
    private function getCustomerPostalCode(): string
    {
        return empty($this->deal->customer->addressData->postal_code)
            ? ''
            : " Индекс=\"{$this->deal->customer->addressData->postal_code}\"";
    }

    /**
     * @return string
     */
    private function getCustomerStreet(): string
    {
        return empty($this->deal->customer->addressData->street_with_type)
            ? ''
            : " Улица=\"{$this->deal->customer->addressData->street_with_type}\"";
    }

    /**
     * @return string
     */
    private function getCustomerHouse(): string
    {

        return empty($this->deal->customer->addressData->house)
            ? ''
            : " Дом=\"{$this->deal->customer->addressData->house}\"";
    }

    /**
     * @return string
     */
    private function getCustomerBlock(): string
    {

        return empty($this->deal->customer->addressData->block)
            ? ''
            : " Корпус=\"{$this->deal->customer->addressData->block}\"";
    }

    /**
     * @return string
     */
    private function getCustomerRoom(): string
    {

        return !empty($this->deal->customer->addressData->flat)
            ? " Кварт=\"{$this->deal->customer->addressData->flat}\""
            : (!empty($this->deal->customer->addressData->room)
                ? " Кварт=\"{$this->deal->customer->addressData->room}\""
                : '');
    }

    /**
     * Краткое наименование грузополучателя
     * @return string
     */
    private function getCustomerShortName(): string
    {
        return htmlspecialchars($this->deal->customer->short_name ?? '');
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
    private function getDealCommissionPrice(): string
    {
        return $this->deal->commission->price ? number_format($this->deal->commission->price, 2, '.', '') : '';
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
    private function getDealCommissionBudget(): string
    {
        return $this->deal->commission->budget ? number_format($this->deal->commission->budget, 2, '.', '') : '';
    }

    /**
     * @return string
     */
    private function getDealCommissionVatSum(): string
    {
        return $this->deal->commission->vat_sum ? number_format($this->deal->commission->vat_sum, 2, '.', '') : '';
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
     * Краткое наименование экономического субъекта - составителя файла обмена счета-фактуры (информации продавца)
     * @return string
     */
    private function getOrganizationShortName(): string
    {
        return htmlspecialchars($this->deal->organization->entity->short_name ?? '');
    }

    /**
     * Имя директора
     *
     * @return string
     */
    private function getOrganizationDirectorFirstname(): string
    {
        if (!$this->deal->organization->entity->director->person()) {
            return '';
        }
        return $this->deal->organization->entity->director->person()->first_name ?? '';
    }

    /**
     * Отчество директора
     *
     * @return string
     */
    private function getOrganizationDirectorMiddlename(): string
    {
        if (!$this->deal->organization->entity->director->person()) {
            return '';
        }
        return $this->deal->organization->entity->director->person()->middle_name ?? '';
    }

    /**
     * Фамилия директора
     *
     * @return string
     */
    private function getOrganizationDirectorLastname(): string
    {
        if (!$this->deal->organization->entity->director->person()) {
            return '';
        }
        return $this->deal->organization->entity->director->person()->last_name ?? '';
    }

    /**
     * @return string
     */
    public function filename(): string
    {
        return self::PREFIX .
            '_' . $this->getRecipientId() .
            '_' . $this->getSenderId() .
            '.' . $this::getExtension()->value;
    }

    /**
     * @param string $directory
     *
     * @return $this
     */
    public function save(string $directory): static
    {
        $this->content = iconv('utf-8', 'windows-1251', $this->content);
        return parent::save($directory);
    }
}
