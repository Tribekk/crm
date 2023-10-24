import Field from './Field';
import CountriesEnum from "@/js/api/Enums/ContriesEnum";
import AbstractFieldList from "@app/service/Bid/AbstractFieldList";
import {DocumentTypeEnum, MaritalStatusEnum} from "@/js/api/Enums/EnumList";

class FieldList extends AbstractFieldList {

  fields = {
    "bid": {
      "number_request": new Field(
        {
          "title": "Заявка №",
          "component": "YoInput",
          "model": "bid.number_request",
          "section": "bid",
          "disabled": true,
        }
      ),
      "exec_sum": new Field(
        {
          "title": "Сумма заявки, ₽",
          "component": "YoCurrencyInput",
          "model": "bid.extended.exec_sum",
          "rules": {required: true, min_value: 10},
          "section": "bid",
          "disabled": true,
        }
      ),
      "avans": new Field(
        {
          "title": "Предусмотрен ли в контракте аванс",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.extended.avans",
          "section": "bid",
          "rules": {"required": true}
        }
      ),
      "avans_sum": new Field(
        {
          "title": "Сумма аванса",
          "component": "YoCurrencyInput",
          "model": "bid.extended.avans_sum",
          "section": "bid",
          "rules": {"required": true},
          "placeholder": "Введите сумму аванса",
          "hidden": () => !this.conditionService.displayConditions.displayAvansSumInput(),
        }
      ),
      "purchase_date_publish": new Field(
        {
          "title": "Дата закупки",
          "component": "YoDate",
          "model": "bid.extended.purchase_date_publish",
          "section": "bid",
          "rules": {"required": true}
        }
      ),
      "bg_type": new Field(
        {
          "title": "Тип заявки",
          "component": "Specific/YoBidTypes",
          "model": "bid.bg_type",
          "section": "bid",
          "rules": {"required": true},
          "disabled": true,
        }
      ),
      "proposed_price": new Field(
        {
          "title": "Предложенная цена контракта, ₽",
          "component": "YoCurrencyInput",
          "model": "bid.extended.proposed_price",
          "section": "bid",
          "rules": {"required": true},
        }
      ),
      "contract_date": new Field(
        {
          "title": "Дата заключения контракта",
          "component": "YoDate",
          "model": "bid.extended.contract_date",
          "section": "bid",
          "rules": {"required": true},
          "placeholder": "Введите дату",
        }
      ),
      "okpd_2": new Field(
        {
          "title": "ОКПД-2",
          "component": "YoInput",
          "model": "bid.extended.okpd_2",
          "section": "bid",
          "rules": {"required": true, "okpd": true,},
          "disabled": false,
        }
      ),
      "one_supplier": new Field(
        {
          "title": "Единственный поставщик",
          "component": "YoCheckbox",
          "model": "bid.extended.one_supplier",
          "section": "bid",
          "rules": {"required": true},
          "disabled": false,
          "defaultValue": false,
        }
      ),
      "without_placement": new Field(
        {
          "title": "Без размещения",
          "component": "YoCheckbox",
          "model": "bid.extended.without_placement",
          "section": "bid",
          "rules": {"required": true},
          "disabled": false,
          "defaultValue": false,
        }
      ),
      "contract_location": new Field(
        {
          "title": "Регион оказания услуг/выполнения работ в контракте",
          "component": "YoInput",
          "model": "bid.extended.contract_location",
          "section": "bid",
          "rules": {"required": true},
          "watcher": () => this.conditionService.watcher.watchContractLocation(),
        }
      ),
      "provider_ident_type": new Field(
        {
          "title": "Способ определения поставщика",
          "component": "YoInput",
          "model": "bid.extended.provider_ident_type",
          "section": "bid",
          "rules": {"required": true}
        }
      ),
      "contract_reg_num": new Field(
        {
          "title": "Номер контракта",
          "component": "YoInput",
          "model": "bid.extended.contract_reg_num",
          "section": "bid",
          "rules": {"required": true}
        }
      ),
      "date_issue": new Field(
        {
          "title": "Дата выдачи",
          "component": "YoDate",
          "model": "bid.date_issue",
          "section": "bid",
          "rules": {"required": true},
          "disabled": true,
          "placeholder": "Введите дату",
        }
      ),
      "date_finish": new Field(
        {
          "title": "Дата окончания",
          "component": "YoDate",
          "model": "bid.date_finish",
          "section": "bid",
          "rules": {"required": true},
          "disabled": true,
          "placeholder": "Введите дату",
        }
      ),
      "desired_issue_date": new Field(
        {
          "title": "Желаемая дата выдачи",
          "component": "YoDate",
          "model": "bid.extended.desired_issue_date",
          "section": "bid",
          "rules": {"required": true, "notTooOld": true},
          "placeholder": "Введите дату",
        }
      ),
      "leasing_object": new Field(
        {
          "title": "Предмет лизинга",
          "component": "YoInput",
          "model": "bid.extended.leasing_object",
          "section": "bid",
          "rules": {"required": true},
        }
      ),
      "leasing_purpose": new Field(
        {
          "title": "Цель приобретения лизинга",
          "component": "YoInput",
          "model": "bid.extended.leasing_purpose",
          "section": "bid",
          "rules": {"required": true},
        }
      ),
      "has_warranty_commitments": new Field(
        {
          "title": "Наличие гарантийных обязательств",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.extended.has_warranty_commitments",
          "section": "bid",
          "rules": {"required": true}
        }
      ),
      "is_beneficiary_form": new Field(
        {
          "title": "БГ по форме бенефициара",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.extended.is_beneficiary_form",
          "section": "bid",
          "rules": {"required": true}
        }
      ),
      "is_no_doubt_write_off": new Field(
        {
          "title": "Бесспорное списание",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.extended.is_no_doubt_write_off",
          "section": "bid",
          "rules": {"required": true}
        }
      ),
      "object": new Field(
        {
          "title": "Предмет контракта / объект закупки",
          "component": "YoInput",
          "model": "bid.extended.object",
          "section": "bid",
          "rules": {"required": true}
        }
      ),
      "purchase": new Field(
        {
          "title": "Номер закупки",
          "component": "YoInput",
          "model": "bid.extended.purchase",
          "section": "bid",
          "rules": {"required": true},
          "disabled": () => this.conditionService.disableConditions.purchaseDisabled(),
        }
      ),
      "purchase_code": new Field(
        {
          "title": "Идентификационный код закупки",
          "component": "YoInput",
          "model": "bid.extended.purchase_code",
          "section": "bid",
          "disabled": false,
          "rules": {"required": true, length: 36, numeric: true},
          "hidden": () => !this.conditionService.displayConditions.displayPurchaseCodeInput(),
        }
      ),
      "is_private_auction": new Field(
        {
          "title": "Публиковать в закрытом реестре",
          "component": "YoCheckbox",
          "model": "bid.extended.is_private_auction",
          "section": "bid",
          "disabled": false,
          "rules": {required: true},
          "defaultValue": false,
        }
      ),
      "approved_winner_document_date": new Field(
        {
          "title": "Дата документа утвердившего победителя",
          "component": "YoDate",
          "model": "bid.extended.approved_winner_document_date",
          "section": "bid",
          "rules": {required: true},
          "disabled": false,
        }
      ),
      "approved_winner_document_number": new Field(
        {
          "title": "№ документа утвердившего победителя",
          "component": "YoInput",
          "model": "bid.extended.approved_winner_document_number",
          "section": "bid",
          "rules": {required: true},
          "disabled": false,
        }
      ),
      "p_505": new Field(
        {
          "title": "Признак 505 ПП",
          "component": "YoCheckbox",
          "model": "bid.extended.p_505",
          "section": "bid",
          "disabled": false,
          "rules": {required: true},
          "defaultValue": false,
        }
      ),
      "warranty_extension": new Field(
        {
          "title": "Продление гарантии",
          "component": "YoCheckbox",
          "model": "bid.extended.warranty_extension",
          "section": "bid",
          "disabled": false,
          "rules": {required: true},
          "defaultValue": false,
        }
      ),
      "region_code": new Field(
        {
          "title": "Наименование субъекта РФ заказчика",
          "component": "Specific/YoRegionSelect",
          "model": "bid.customer.region_code",
          "section": "bid",
          "rules": {"required": true}
        }
      ),
      "start_price": new Field(
        {
          "title": "Начальная максимальная цена контракта (НМЦК), ₽",
          "component": "YoCurrencyInput",
          "model": "bid.extended.start_price",
          "rules": {"required": true, "min_value": 10},
          "section": "bid"
        }
      ),
      "customer.inn": new Field(
        {
          "title": "ИНН заказчика",
          "component": "Specific/YoInn",
          "model": "bid.customer.inn",
          "rules": {"required": true},
          "section": "bid",
          "misc": {"subSection": "customerInfo"},
        }
      ),
      "customer.kpp": new Field(
        {
          "title": "КПП заказчика",
          "component": "YoInput",
          "model": "bid.customer.kpp",
          "rules": {"required": true},
          "section": "bid",
          "misc": {"subSection": "customerInfo"},
        }
      ),
      "customer.ogrn": new Field(
        {
          "title": "ОГРН заказчика",
          "component": "YoInput",
          "model": "bid.customer.ogrn",
          "rules": {"required": true},
          "section": "bid",
          "hidden": () => !this.conditionService.displayConditions.displayCustomerOgrn(),
          "misc": {"subSection": "customerInfo"},
        }
      ),
      "customer.oktmo": new Field(
        {
          "title": "ОКТМО заказчика",
          "component": "YoInput",
          "model": "bid.customer.oktmo",
          "rules": {"required": true},
          "section": "bid",
          "hidden": () => !this.conditionService.displayConditions.displayCustomerOktmo(),
          "misc": {"subSection": "customerInfo"},
        }
      ),
      "customer.full_name": new Field(
        {
          "title": "Наименование заказчика",
          "component": "YoInput",
          "model": "bid.customer.full_name",
          "rules": {"required": true},
          "section": "bid",
          "hidden": () => !this.conditionService.displayConditions.displayCustomerFullName(),
          "misc": {"subSection": "customerInfo"},
        }
      ),
      "customer.legal_address": new Field(
        {
          "title": "Юридический адрес заказчика",
          "component": "Specific/YoDaData",
          "model": "bid.customer.legal_address",
          "rules": {"required": true},
          "section": "bid",
          "misc": {"subSection": "customerInfo"},
        }
      ),
      "customer.real_address": new Field(
        {
          "title": "Фактический адрес заказчика",
          "component": "Specific/YoDaData",
          "model": "bid.customer.real_address",
          "rules": {"required": true},
          "section": "bid",
          "misc": {"subSection": "customerInfo"},
        }
      ),
      "customer.is_real_address_equals_legal": new Field(
        {
          "title": "Совпадает с юридическим адресом",
          "component": "YoCheckbox",
          "model": "bid.customer.is_real_address_equals_legal",
          "section": "bid",
          "watcher": () => this.conditionService.watcher.watchCustomerRealAddressEqualCheckbox(),
          "hidden": () => !this.conditionService.displayConditions.displayCustomerIsRealAddressEqualsAddress(),
          "bankSlugs": () => this.conditionService.valueConditions.customerRealAddressBankSlugs(),
          "boundModel": "bid.customer.real_address",
          "isImmediateWatcher": true,
          "forceInclude": true,
        }
      ),
      "customer.contact_phone": new Field(
        {
          "title": "Контактный телефон",
          "model": "bid.customer.contact_phone",
          "section": "bid",
          "misc": {"subSection": "customerInfo"},
          "component": "Specific/YoPhone",
          "rules": {"required": true, "phoneWithoutMultiRepetitions": true, "validPhone": true},
        }
      ),
      "customer.contact_email": new Field(
        {
          "title": "Контактный email",
          "model": "bid.customer.contact_email",
          "section": "bid",
          "misc": {"subSection": "customerInfo"},
          "component": "YoInput",
          "rules": {"required": true, "email": true},
        }
      ),
      "previous_banks": new Field(
        {
          "title": "Банки, в которых ранее рассматривалась заявка",
          "component": "YoInput",
          "model": "bid.extended.previous_banks",
          "rules": {"required": true},
          "section": "bid",
          "misc": {"subSection": "rejectedInfo"},
        }
      ),
      "previous_reject_reasons": new Field(
        {
          "title": "Причины отказов",
          "component": "YoInput",
          "model": "bid.extended.previous_reject_reasons",
          "rules": {"required": true},
          "section": "bid",
          "misc": {"subSection": "rejectedInfo"},
        }
      ),
      "is_ready_to_pay_second_bill": new Field(
        {
          "title": 'Готовы оплатить "второй счет"',
          "component": "Specific/YoYesNoSelect",
          "model": "bid.extended.is_ready_to_pay_second_bill",
          "rules": {"required": true},
          "section": "bid",
          "misc": {"subSection": "rejectedInfo"},
        }
      ),
    },
    "principal": {
      "authorized_capital": new Field(
        {
          "title": "Размер уплаченного уставного капитала",
          "component": "YoCurrencyInput",
          "model": "bid.principal.authorized_capital",
          "rules": {"required": true},
          "section": "principal",
        }
      ),
      "full_name": new Field(
        {
          "title": "Наименование",
          "component": "YoInput",
          "model": "bid.principal.full_name",
          "rules": {"required": true},
          "section": "principal",
          "disabled": true,
        }
      ),
      "short_name": new Field(
        {
          "title": "Наименование",
          "component": "YoInput",
          "model": "bid.principal.short_name",
          "rules": {"required": true},
          "section": "principal",
          "disabled": true,
        }
      ),
      "supreme_governing_body": new Field(
        {
          "title": "Высший орган управления",
          "component": "Specific/YoSupremeGoverningBodySelect",
          "model": "bid.principal.supreme_governing_body",
          "rules": {"required": true},
          "section": "principal",
        }
      ),
      "is_patent_used": new Field(
        {
          "title": "Применение патента",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_patent_used",
          "rules": {"required": true},
          "section": "principal",
        }
      ),
      "inn": new Field(
        {
          "title": "ИНН",
          "component": "Specific/YoInn",
          "model": "bid.principal.inn",
          "rules": {required: true},
          "section": "principal",
          "disabled": true,
        }
      ),
      "kpp": new Field(
        {
          "title": "КПП",
          "component": "YoInput",
          "model": "bid.principal.kpp",
          "rules": {"required": true},
          "section": "principal"
        }
      ),
      "ogrn": new Field(
        {
          "component": "YoInput",
          "model": "bid.principal.ogrn",
          "rules": {required: true},
          "section": "principal",
          "disabled": true,
        }
      ),
      "okpo": new Field(
        {
          "title": "ОКПО",
          "component": "YoInput",
          "model": "bid.principal.okpo",
          "rules": {required: true},
          "section": "principal",
        }
      ),
      "okved": new Field(
        {
          "title": "Основной ОКВЭД",
          "component": "YoInput",
          "model": "bid.principal.okved",
          "rules": {required: true},
          "section": "principal",
        }
      ),
      "okato": new Field(
        {
          "title": "ОКАТО",
          "component": "YoInput",
          "model": "bid.principal.okato",
          "section": "principal",
          "rules": {"required": true, "okato": true}
        }
      ),
      "okopf": new Field(
        {
          "title": "ОКОПФ",
          "component": "YoInput",
          "model": "bid.principal.okopf",
          "section": "principal",
          "rules": {"required": true}
        }
      ),
      "oktmo": new Field(
        {
          "title": "ОКТМО",
          "component": "YoInput",
          "model": "bid.principal.oktmo",
          "section": "principal",
          "rules": {"required": true}
        }
      ),
      "contact_name": new Field(
        {
          "title": "Контактное лицо",
          "component": "YoInput",
          "model": "bid.principal.contact_name",
          "rules": {"required": true, "validContactName": true,},
          "section": "principal"
        }
      ),
      "contact_phone": new Field(
        {
          "title": "Контактный телефон",
          "component": "Specific/YoPhone",
          "model": "bid.principal.contact_phone",
          "rules": {"required": true, "phoneWithoutMultiRepetitions": true, "validPhone": true},
          "section": "principal"
        }
      ),
      "contact_email": new Field(
        {
          "title": "Контактный email",
          "component": "YoInput",
          "model": "bid.principal.contact_email",
          "rules": {"required": true, "email": true},
          "section": "principal"
        }
      ),
      "contact_position": new Field(
        {
          "title": "Должность контактного лица",
          "component": "YoInput",
          "model": "bid.principal.contact_position",
          "rules": {"required": true, "onlyCyrillic": true,},
          "section": "principal",
        }
      ),

      "has_site": new Field(
        {
          "title": "У организации есть веб-сайт",
          "component": "Specific/YoYesNoSelect",
          "model": 'misc.bid.principal.has_site',
          "initialValue": () => this.conditionService.valueConditions.entityHasSite(),
          "section": "principal",
          "forceInclude": true,
          "watcher": () => this.conditionService.watcher.watchEntityHasSite(),
          "hidden": () => !this.conditionService.displayConditions.displayPrincipalHasSiteSelect(),
        }
      ),
      "contact_site": new Field(
        {
          "title": "Сайт",
          "component": "YoInput",
          "model": "bid.principal.contact_site",
          "section": "principal",
          "hidden": () => !this.conditionService.displayConditions.displayPrincipalContactSite(),
        }
      ),
      "legal_address": new Field(
        {
          "title": "Юридический адрес – адрес регистрации",
          "component": "Specific/YoDaData",
          "model": "bid.principal.legal_address",
          "section": "principal",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true},
          "watcher": () => this.conditionService.watcher.watchEntityLegalAddress(),
        }
      ),
      "real_address": new Field(
        {
          "title": "Фактический адрес – адрес местонахождения",
          "component": "Specific/YoDaData",
          "model": "bid.principal.real_address",
          "section": "principal",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true},
          "disabled": () => this.conditionService.disableConditions.realAddressDisabled(),
          "watcher": () => this.conditionService.watcher.watchEntityRealAddress(),
        }
      ),
      "is_real_address_equals_legal": new Field(
        {
          "title": "Совпадает с юридическим адресом",
          "component": "YoCheckbox",
          "model": "bid.principal.is_real_address_equals_legal",
          "section": "principal",
          "rules": {"required": true},
          "watcher": () => this.conditionService.watcher.watchEntityRealAddressEqualCheckbox(),
          "isImmediateWatcher": true,
          "boundModel": "bid.principal.real_address",
        }
      ),
      "post_address": new Field(
        {
          "title": "Почтовый адрес",
          "component": "Specific/YoDaData",
          "model": "bid.principal.post_address",
          "section": "principal",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true},
          "disabled": () => this.conditionService.disableConditions.postAddressDisabled(),
        }
      ),
      "is_post_address_equals_real": new Field(
        {
          "title": "Совпадает с фактическим адресом",
          "component": "YoCheckbox",
          "model": "bid.principal.is_post_address_equals_real",
          "section": "principal",
          "rules": {"required": true},
          "watcher": () => this.conditionService.watcher.watchEntityIsPostAddressEqualsReal(),
        }
      ),
      "registration_address": new Field(
        {
          "title": "Место государственной регистрации (местонахождение) юридического лица (из учредительных документов юридического лица)",
          "component": "YoInput",
          "model": "bid.principal.registration_address",
          "section": "principal",
          "rules": {"required": true},
        }
      ),
      "registration_authority_inn": new Field(
        {
          "title": "Регистрирующий орган (ИНН)",
          "component": "Specific/YoInn",
          "model": "bid.principal.registration_authority_inn",
          "section": "principal",
          "rules": {"required": true},
        }
      ),
      "bank_account_number": new Field(
        {
          "title": "Номер р/с",
          "component": "Specific/YoBankAccountNumber",
          "model": "bid.principal.bank_account_number",
          "rules": {"required": true, "validBankAccountNumber": true},
          "section": "principal",
          "misc": {"subSection": "bankInfo"},
        }
      ),
      "bank_bik": new Field(
        {
          "title": "БИК Банка",
          "component": "Specific/YoBankBik",
          "model": "bid.principal.bank_bik",
          "rules": {"required": true, "validBik": true},
          "section": "principal",
          "listener": () => this.conditionService.componentListener.listenEntityBankBik(),
          "misc": {"subSection": "bankInfo"},
        }
      ),
      "bank_name": new Field(
        {
          "title": "Наименование Банка",
          "component": "YoInput",
          "model": "bid.principal.bank_name",
          "rules": {"required": true},
          "section": "principal",
          "disabled": true,
          "misc": {"subSection": "bankInfo"},
          "tooltip": "Поле автоматически заполняется после ввода БИК",
          "placeholder": "Наименование банка",
        }
      ),
      "bank_correspondent_account": new Field(
        {
          "title": "Кор. счет Банка",
          "component": "YoInput",
          "model": "bid.principal.bank_correspondent_account",
          "rules": {"required": true},
          "section": "principal",
          "disabled": true,
          "misc": {"subSection": "bankInfo"},
          "tooltip": "Поле автоматически заполняется после ввода БИК",
          "placeholder": "Кор. счет Банка",
        }
      ),
      "taxation_system": new Field(
        {
          "title": "Система налогообложения",
          "component": "Specific/YoTaxationSystemSelect",
          "model": "bid.principal.taxation_system",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "has_property_availability": new Field(
        {
          "title": "Наличие недвижимости в активах бизнеса",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_property_availability",
          "section": "principal",
          "rules": {"required": true},
          "initialValue": false,
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "has_active_credits": new Field(
        {
          "title": "Наличие действующих кредитных продуктов (кредиты, овердрафты, банковские гарантии, непокрытые аккредитивы)",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_active_credits",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "has_extra_pledge": new Field(
        {
          "title": "Наличие дополнительного залога",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_extra_pledge",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "extra_pledge_type": new Field(
        {
          "title": "Вид залогового имущества",
          "component": "Specific/YoPledgeTypeSelect",
          "model": "bid.principal.extra_pledge_type",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
          "hidden": () => !this.conditionService.displayConditions.displayPledgeTypeSelect(),
        }
      ),
      "has_bank_file_cabinet_debt": new Field(
        {
          "title": "Имеет текущую картотеку неоплаченных расчетных документов к банковским счетам Клиента",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_bank_file_cabinet_debt",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "has_less_hundred_employees": new Field(
        {
          "title": "Количество работников в штате Клиента <b>не</b> более 100 человек",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_less_hundred_employees",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "number_employees": new Field(
        {
          "title": "Количество сотрудников (ед.)",
          "component": "Specific/YoEmployeesAmount",
          "model": "bid.principal.number_employees",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "number_employees_int": new Field(
        {
          "title": "Количество сотрудников (ед.)",
          "component": "YoInputNumeric",
          "model": "bid.principal.number_employees_int",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "share_largest_buyer": new Field(
        {
          "title": "Доля крупнейшего покупателя, %",
          "component": "Specific/YoShareLargestBuyer",
          "model": "bid.principal.share_largest_buyer",
          "section": "principal",
          "rules": {"required": true},
          "placeholder": "Введите долю",
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "term_work_with_bank": new Field(
        {
          "title": "Срок работы с банком, лет",
          "component": "Specific/YoTermWorkWithBank",
          "model": "bid.principal.term_work_with_bank",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "accounting_type": new Field(
        {
          "title": "Сообщаем следующую информация о ведении бух. учете Принципала",
          "component": "Specific/YoAccountingTypeSelect",
          "model": "bid.principal.accounting_type",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "has_completed_similar_contracts": new Field(
        {
          "title": "Наличие исполненных сопоставимых коммерческих контрактов",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_completed_similar_contracts",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "has_entity_surety": new Field(
        {
          "title": "Наличие поручительства ЮЛ",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_entity_surety",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "wage_fund_amount": new Field(
        {
          "title": "Среднемесячный фонд оплаты труда (ФОТ) (согласно отчетности РСВ-1 ПФР на момент предоставления сведений), руб.",
          "component": "YoCurrencyInput",
          "model": "bid.principal.wage_fund_amount",
          "section": "principal",
          "rules": {"required": true, "min_value": 0},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_debt_debit": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_debt_debit",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_dept_budget_rf": new Field(
        {
          "title": "Клиент имеет задолженность перед федеральным бюджетом, бюджетами Российской Федерации, местными бюджетами и внебюджетными фондами",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_dept_budget_rf",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_license_activity": new Field(
        {
          "title": "Наличие лицензий на право осуществления деятельности, подлежащей лицензированию",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_license_activity",
          "section": "principal",
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_long_debt_workers": new Field(
        {
          "title": "Клиент имеет просроченную задолженность перед работниками по заработной плате срочностью более 30 календарных дней",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_long_debt_workers",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_process_liquid": new Field(
        {
          "title": "Клиент находится в процессе ликвидации или процедуры банкротства",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_process_liquid",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_strategy_fz_213": new Field(
        {
          "title": "Клиент входит в перечень стратегических предприятий в соответствии с 213-ФЗ",
          "component": "Specific/YoYesNoSelect",
          // Различие в написании is_strategy_fz213 и is_strategy_fz_213 - не ошибка
          "model": "bid.principal.is_strategy_fz_213",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "branch_number": new Field(
        {
          "title": "Номер записи об аккредитации филиала, представительства иностранного юридического лица в государственном реестре аккредитованных филиалов, представительств иностранных юридических лиц/регистрационный номер юридического лица по месту учреждения и регистрации - для нерезидента (при наличии)",
          "component": "YoInput",
          "model": "bid.principal.branch_number",
          "section": "principal",
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "has_board_of_directors": new Field(
        {
          "title": "Наличие Совета директоров в организации",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_board_of_directors",
          "section": "principal",
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "has_other_employees": new Field(
        {
          "title": "В штате имеются работники помимо единого единоличного исполнительного органа и главного бухгалтера",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_other_employees",
          "section": "principal",
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "salary_fund": new Field(
        {
          "title": "Размер фонда оплаты труда",
          "component": "YoCurrencyInput",
          "model": "bid.principal.salary_fund",
          "section": "principal",
          "rules": {"required": true},
        }
      ),
      "has_claim_from_customer": new Field(
        {
          "title": "Бенефициар предъявлял требования в банки, по контрактам, исполнителем по которым выступала Компания, за последние 3 года до даты подачи Заявки",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.has_claim_from_customer",
          "section": "principal",
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_debt_on_loans": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_debt_on_loans",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_change_of_director": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_change_of_director",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_loss_of_documents": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_loss_of_documents",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_address_change": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_address_change",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_no_living_wage": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_no_living_wage",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_was_held_criminally": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_was_held_criminally",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_impossibility_of_leadership": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_impossibility_of_leadership",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_default_on_principal": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_default_on_principal",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_regressive_delay": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_regressive_delay",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_bank_payments": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_bank_payments",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_loan_restructured": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_loan_restructured",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_heterogeneous_loan": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_heterogeneous_loan",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "is_no_located_address": new Field(
        {
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.is_no_located_address",
          "section": "principal",
          "rules": {"required": true},
          "misc": {"subSection": "otherInfo"},
        }
      ),
      "tax_declaration": new Field(
        {
          "title": "Клиент отчитывается путем сдачи налоговых деклараций и предоставит их по запросу",
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.tax_declaration",
          "section": "principal",
          "misc": {"subSection": "otherInfo"},
          "defaultValue": true,
        }
      ),
      "book_of_accounts": new Field(
        {
          "title": "Клиент ведет книгу учета доходов и расходов и предоставит ее по запросу",
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.book_of_accounts",
          "section": "principal",
          "misc": {"subSection": "otherInfo"},
          "defaultValue": true,
        }
      ),
      "bank_statement": new Field(
        {
          "title": "Клиент предоставит по запросу выписки по расчетному счету",
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.bank_statement",
          "section": "principal",
          "misc": {"subSection": "otherInfo"},
          "defaultValue": true,
        }
      ),
      "credit_history_subject_code": new Field(
        {
          "title": "Код субъекта кредитной истории",
          "component": "YoInput",
          "model": "bid.principal.credit_history_subject_code",
          "section": "principal",
        }
      ),
    },
    "director": {
      "first_name": new Field(
        {
          "title": "Имя",
          "component": "YoInput",
          "model": "bid.principal.director.first_name",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorFioInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "last_name": new Field(
        {
          "title": "Фамилия",
          "component": "YoInput",
          "model": "bid.principal.director.last_name",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorFioInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "middle_name": new Field(
        {
          "title": "Отчество",
          "component": "YoInput",
          "model": "bid.principal.director.middle_name",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorFioInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "inn": new Field(
        {
          "title": "ИНН",
          "component": "Specific/YoInn",
          "model": "bid.principal.director.inn",
          "rules": {"required": true},
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInn(),
          "misc": {"subSection": "director"},
        }
      ),
      "snils": new Field(
        {
          "title": "СНИЛС",
          "component": "Specific/YoSnils",
          "model": "bid.principal.director.snils",
          "rules": {validSnils: true, required: true},
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "position": new Field(
        {
          "title": "Должность",
          "component": "YoInput",
          "model": "bid.principal.director.position",
          "section": "director",
          "rules": {"required": true, "onlyCyrillic": true,},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "gender": new Field(
        {
          "title": "Пол",
          "component": "Specific/YoGenderSelect",
          "model": "bid.principal.director.gender",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "marital_status": new Field(
        {
          "title": "Семейное положение",
          "component": "Specific/YoMaritalStatusSelect",
          "model": "bid.principal.director.marital_status",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
          "defaultValue": MaritalStatusEnum.UNMARRIED.getId(),
        }
      ),
      "share": new Field(
        {
          "title": "Доля, %",
          "component": "Specific/YoShare",
          "model": "bid.principal.director.share",
          "section": "director",
          "rules": {required: true, /*notEmptyShare: true*/},
          "placeholder": "Введите долю",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorShareInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "contact_phone_secondary": new Field(
        {
          "title": "Телефон (мобильный)",
          "component": "Specific/YoPhone",
          "model": "bid.principal.director.contact_phone_secondary",
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
          "rules": {"phoneWithoutMultiRepetitions": true, "validPhone": true},
        }
      ),
      "contact_phone": new Field(
        {
          "title": "Контактный телефон",
          "component": "Specific/YoPhone",
          "model": "bid.principal.director.contact_phone",
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "rules": {"required": true, "phoneWithoutMultiRepetitions": true, "validPhone": true},
          "misc": {"subSection": "director"},
        }
      ),
      "contact_email": new Field(
        {
          "title": "Контактный email",
          "component": "YoInput",
          "model": "bid.principal.director.contact_email",
          "rules": {"required": true, "email": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "section": "director",
          "misc": {"subSection": "director"},
        }
      ),
      "power_document.name": new Field(
        {
          "title": "Решение / Приказ о назначении",
          "component": "YoInput",
          "model": "bid.principal.director.power_document.name",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "power_document.issue_date": new Field(
        {
          "title": "Дата предоставления полномочий",
          "component": "YoDate",
          "model": "bid.principal.director.power_document.issue_date",
          "rules": {"required": true, "notFuture": true, "notTooOld": true},
          "section": "director",
          "placeholder": "Введите дату",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "power_document.end_date": new Field(
        {
          "title": "Срок действия полномочий",
          "component": "YoDate",
          "model": "bid.principal.director.power_document.end_date",
          "rules": {"required": true, "notTooOld": true},
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "is_public_person": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.director.is_public_person",
          "section": "director",
          "rules": {"required": true},
          "initialValue": false,
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "is_relative_to_public_person": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.director.is_relative_to_public_person",
          "section": "director",
          "rules": {"required": true},
          "initialValue": false,
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "birth_date": new Field(
        {
          "title": "Дата рождения",
          "component": "YoDate",
          "model": "bid.principal.director.birth_date",
          "rules": {"required": true, "adult": true, "notTooOld": true},
          "section": "director",
          "placeholder": "Введите дату",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director", "subSubSection": "director-document-info"},
        }
      ),
      "birth_place": new Field(
        {
          "title": "Место рождения (точно как в паспорте)",
          "component": "YoInput",
          "model": "bid.principal.director.birth_place",
          "section": "director",
          "rules": {"required": true, "notEmptyAddress": true, "onlyCyrillic": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director", "subSubSection": "director-document-info"},
        }
      ),
      "citizenship": new Field(
        {
          "title": "Гражданство",
          "component": "Specific/YoCountrySelect",
          "model": "bid.principal.director.citizenship",
          "section": "director",
          "rules": {"required": true},
          "initialValue": CountriesEnum.COUNTRY_RU.getTitle(),
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorCitizenship(),
          "misc": {"subSection": "director", "subSubSection": "director-document-info"},
        }
      ),
      "document_type": new Field(
        {
          "title": "Документ, подтверждающий право пребывания в РФ",
          "component": "Specific/YoDocumentType",
          "model": "bid.principal.director.document_type",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorDocumentTypeSelect(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "initialValue": DocumentTypeEnum.PASSPORT.getId(),
          "misc": {"subSection": "director", "subSubSection": "director-document-info"},
        }
      ),
      "document_series": new Field(
        {
          "title": "Серия",
          "component": "Specific/YoDocumentSeries",
          "model": "bid.principal.director.document_series",
          "rules": () => this.conditionService.rules.directorDocumentSeriesRule(),
          "section": "director",
          "placeholder": "Введите серию",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director", "subSubSection": "director-document-info"},
        }
      ),
      "document_number": new Field(
        {
          "title": "Номер",
          "component": "Specific/YoDocumentNumber",
          "model": "bid.principal.director.document_number",
          "rules": () => this.conditionService.rules.directorDocumentNumberRule(),
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director", "subSubSection": "director-document-info"},
        }
      ),
      "document_date": new Field(
        {
          "title": "Дата выдачи",
          "component": "YoDate",
          "model": "bid.principal.director.document_date",
          "rules": {"required": true, "notFuture": true, "notTooOld": true},
          "section": "director",
          "placeholder": "Введите дату",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director", "subSubSection": "director-document-info"},
        }
      ),
      "document_code": new Field(
        {
          "title": "Код подразделения",
          "component": "Specific/YoDaDataFms",
          "model": "bid.principal.director.document_code",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "listener": () => this.conditionService.componentListener.listenDirectorDocumentCode(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director", "subSubSection": "director-document-info"},
        }
      ),
      "document_issued": new Field(
        {
          "title": "Кем выдан",
          "component": "YoInput",
          "model": "bid.principal.director.document_issued",
          "section": "director",
          "rules": {"required": true, "onlyCyrillic": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director", "subSubSection": "director-document-info"},
        }
      ),
      "address": new Field(
        {
          "title": "Адрес места жительства (регистрации)",
          "component": "Specific/YoDaData",
          "model": "bid.principal.director.address",
          "section": "director",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true,},
          "initialValue": {},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorAddress(),
          "misc": {"subSection": "director"},
        }
      ),
      "real_address": new Field(
        {
          "title": "Фактический адрес – адрес местонахождения",
          "component": "Specific/YoDaData",
          "model": "bid.principal.director.real_address",
          "section": "director",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "disabled": () => this.conditionService.disableConditions.directorRealAddressDisabled(),
          "misc": {"subSection": "director"},
        }
      ),
      "is_real_address_equals_address": new Field(
        {
          "title": "Совпадает с адресом регистрации",
          "component": "YoCheckbox",
          "model": "bid.principal.director.is_real_address_equals_address",
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displayDirectorIsRealAddressEqualsAddress(),
          "watcher": () => this.conditionService.watcher.watchDirectorRealAddressEqualCheckbox(),
          "isImmediateWatcher": true,
          "boundModel": "bid.principal.director.real_address",
          "forceInclude": true,
          "bankSlugs": () => this.conditionService.valueConditions.directorRealAddressBankSlugs(),
        }
      ),
      "other_boards_of_directors": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.director.other_boards_of_directors",
          "section": "director",
          "initialValue": false,
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "watcher": () => this.conditionService.watcher.watchDirectorInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "is_signer": new Field(
        {
          "title": "Является ли Исполнительный орган подписантом по договору гарантии?",
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.director.is_signer",
          "section": "director",
          "rules": {required: true},
          "hidden": () => !this.conditionService.displayConditions.displayDirectorInput(),
          "initialValue": true,
        }
      ),
      "signer_first_name": new Field(
        {
          "title": "Имя",
          "component": "YoInput",
          "model": "bid.principal.signer.first_name",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_last_name": new Field(
        {
          "title": "Фамилия",
          "component": "YoInput",
          "model": "bid.principal.signer.last_name",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_middle_name": new Field(
        {
          "title": "Отчество",
          "component": "YoInput",
          "model": "bid.principal.signer.middle_name",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_marital_status": new Field(
        {
          "title": "Семейное положение",
          "component": "Specific/YoMaritalStatusSelect",
          "model": "bid.principal.signer.marital_status",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "director"},
        }
      ),
      "signer_inn": new Field(
        {
          "title": "ИНН",
          "component": "Specific/YoInn",
          "model": "bid.principal.signer.inn",
          "rules": {"required": true},
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_snils": new Field(
        {
          "title": "СНИЛС",
          "component": "Specific/YoSnils",
          "model": "bid.principal.signer.snils",
          "rules": {validSnils: true, required: true},
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_share": new Field(
        {
          "title": "Доля, %",
          "component": "Specific/YoShare",
          "model": "bid.principal.signer.share",
          "rules": {"required": true},
          "section": "director",
          "placeholder": "Введите долю",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_position": new Field(
        {
          "title": "Должность",
          "component": "YoInput",
          "model": "bid.principal.signer.position",
          "section": "director",
          "rules": {"required": true, "onlyCyrillic": true,},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_contact_phone_secondary": new Field(
        {
          "title": "Телефон (мобильный)",
          "component": "Specific/YoPhone",
          "model": "bid.principal.signer.contact_phone_secondary",
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
          "rules": {"phoneWithoutMultiRepetitions": true, "validPhone": true},
        }
      ),
      "signer_contact_phone": new Field(
        {
          "title": "Контактный телефон",
          "component": "Specific/YoPhone",
          "model": "bid.principal.signer.contact_phone",
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "rules": {"required": true, "phoneWithoutMultiRepetitions": true, "validPhone": true},
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_contact_email": new Field(
        {
          "title": "Контактный email",
          "component": "YoInput",
          "model": "bid.principal.signer.contact_email",
          "rules": {"required": true, "email": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "section": "director",
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_basis_of_authority": new Field(
        {
          "title": "Основание полномочий",
          "component": "Specific/YoBasisOfAuthoritySelect",
          "model": "bid.principal.signer.basis_of_authority",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
        }
      ),
      "signer_real_address": new Field(
        {
          "title": "Фактический адрес – адрес местонахождения",
          "component": "Specific/YoDaData",
          "model": "bid.principal.signer.real_address",
          "section": "director",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true},
          "misc": {"subSection": "signer"},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "disabled": () => this.conditionService.disableConditions.signerRealAddressDisabled(),
        }
      ),
      "signer_is_real_address_equals_address": new Field(
        {
          "title": "Совпадает с адресом регистрации",
          "component": "YoCheckbox",
          "model": "bid.principal.signer.is_real_address_equals_address",
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displaySignerIsRealAddressEqualsAddress(),
          "watcher": () => this.conditionService.watcher.watchSignerRealAddressEqualCheckbox(),
          "isImmediateWatcher": true,
          "boundModel": "bid.principal.signer.real_address",
          "misc": {"subSection": "signer"},
          "forceInclude": true,
          "bankSlugs": () => this.conditionService.valueConditions.directorRealAddressBankSlugs(),
        }
      ),
      "signer_power_document.number": new Field(
        {
          "title": "Номер доверенности",
          "component": "YoInput",
          "model": "bid.principal.signer.power_document.number",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_power_document.issue_date": new Field(
        {
          "title": "Дата выдачи доверенности",
          "component": "YoDate",
          "model": "bid.principal.signer.power_document.issue_date",
          "rules": {"required": true, "notFuture": true, "notTooOld": true},
          "section": "director",
          "placeholder": "Введите дату",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_power_document.end_date": new Field(
        {
          "title": "Срок действия доверенности",
          "component": "YoDate",
          "model": "bid.principal.signer.power_document.end_date",
          "rules": {"required": true, "notTooOld": true},
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer"},
        }
      ),
      "signer_citizenship": new Field(
        {
          "title": "Гражданство",
          "component": "Specific/YoCountrySelect",
          "model": "bid.principal.signer.citizenship",
          "section": "director",
          "rules": {"required": true},
          "initialValue": CountriesEnum.COUNTRY_RU.getTitle(),
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "watcher": () => this.conditionService.watcher.watchSignerCitizenship(),
          "misc": {"subSection": "signer", "subSubSection": "signer-document-info"},
        }
      ),
      "signer_birth_date": new Field(
        {
          "title": "Дата рождения",
          "component": "YoDate",
          "model": "bid.principal.signer.birth_date",
          "rules": {"required": true, "adult": true, "notTooOld": true},
          "section": "director",
          "placeholder": "Введите дату",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer", "subSubSection": "signer-document-info"},
        }
      ),
      "signer_birth_place": new Field(
        {
          "title": "Место рождения (точно как в паспорте)",
          "component": "YoInput",
          "model": "bid.principal.signer.birth_place",
          "section": "director",
          "rules": {"required": true, "notEmptyAddress": true, "onlyCyrillic": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer", "subSubSection": "signer-document-info"},
        }
      ),
      "signer_document_type": new Field(
        {
          "title": "Документ, подтверждающий право пребывания в РФ",
          "component": "Specific/YoDocumentType",
          "model": "bid.principal.signer.document_type",
          "section": "director",
          "rules": {"required": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerDocumentTypeSelect(),
          "misc": {"subSection": "signer", "subSubSection": "signer-document-info"},
          "initialValue": DocumentTypeEnum.PASSPORT.getId(),
        }
      ),
      "signer_document_series": new Field(
        {
          "title": "Серия",
          "component": "Specific/YoDocumentSeries",
          "model": "bid.principal.signer.document_series",
          "rules": () => this.conditionService.rules.signerDocumentSeriesRule(),
          "section": "director",
          "placeholder": "Введите серию",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer", "subSubSection": "signer-document-info"},
        }
      ),
      "signer_document_number": new Field(
        {
          "title": "Номер",
          "component": "Specific/YoDocumentNumber",
          "model": "bid.principal.signer.document_number",
          "rules": () => this.conditionService.rules.signerDocumentNumberRule(),
          "section": "director",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer", "subSubSection": "signer-document-info"},
        }
      ),
      "signer_document_date": new Field(
        {
          "title": "Дата выдачи",
          "component": "YoDate",
          "model": "bid.principal.signer.document_date",
          "rules": {"required": true, "notFuture": true, "notTooOld": true},
          "section": "director",
          "placeholder": "Введите дату",
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer", "subSubSection": "signer-document-info"},
        }
      ),
      "signer_document_code": new Field(
        {
          "title": "Код подразделения",
          "component": "Specific/YoDaDataFms",
          "model": "bid.principal.signer.document_code",
          "section": "director",
          "rules": {"required": true},
          "listener": () => this.conditionService.componentListener.listenSignerDocumentCode(),
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer", "subSubSection": "signer-document-info"},
        }
      ),
      "signer_document_issued": new Field(
        {
          "title": "Кем выдан",
          "component": "YoInput",
          "model": "bid.principal.signer.document_issued",
          "section": "director",
          "rules": {"required": true, "onlyCyrillic": true},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "misc": {"subSection": "signer", "subSubSection": "signer-document-info"},
        }
      ),
      "signer_address": new Field(
        {
          "title": "Адрес места жительства (регистрации)",
          "component": "Specific/YoDaData",
          "model": "bid.principal.signer.address",
          "section": "director",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true,},
          "initialValue": {},
          "hidden": () => !this.conditionService.displayConditions.displaySignerInput(),
          "watcher": () => this.conditionService.watcher.watchSignerAddress(),
          "misc": {"subSection": "signer"},
        }
      ),
      "basis_of_authority": new Field(
        {
          "title": "Основание полномочий",
          "component": "Specific/YoBasisOfAuthoritySelect",
          "model": "bid.principal.director.basis_of_authority",
          "section": "director",
          "rules": {"required": true},
        }
      ),
      "eio_protocol_date": new Field(
        {
          "title": "Дата протокола ЕИО",
          "component": "YoDate",
          "model": "bid.principal.director.eio_protocol_date",
          "section": "director",
          // "initialValue": false,
          "rules": {"required": true},
        }
      ),
      "eio_protocol_number": new Field(
        {
          "title": "Номер протокола ЕИО",
          "component": "YoInputNumeric",
          "model": "bid.principal.director.eio_protocol_number",
          "section": "director",
          "rules": {"required": true},
        }
      ),
    },
    "beneficiaries": {
      "is_public_authority": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.is_public_authority",
          "section": "beneficiaries",
          "rules": {"required": true},
          "initialValue": false,
          "misc": {"subSection": "additionalEntityInfo"},
        }
      ),
      "is_international": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.is_international",
          "section": "beneficiaries",
          "rules": {"required": true},
          "initialValue": false,
          "misc": {"subSection": "additionalEntityInfo"},
        }
      ),
      "is_emitter": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.is_emitter",
          "section": "beneficiaries",
          "rules": {"required": true},
          "initialValue": false,
          "misc": {"subSection": "additionalEntityInfo"},
        }
      ),
      "is_foreign": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.is_foreign",
          "section": "beneficiaries",
          "rules": {"required": true},
          "initialValue": false,
          "misc": {"subSection": "additionalEntityInfo"},
        }
      ),
      "is_non_resident": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.is_non_resident",
          "section": "beneficiaries",
          "rules": {"required": true},
          "initialValue": false,
          "misc": {"subSection": "additionalEntityInfo"},
        }
      ),
      "is_foreign_structure": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.is_foreign_structure",
          "section": "beneficiaries",
          "rules": {"required": true},
          "initialValue": false,
          "misc": {"subSection": "additionalEntityInfo"},
        }
      ),
      "last_name": new Field(
        {
          "title": "Фамилия",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.last_name",
          "section": "beneficiaries",
          "rules": {"required": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "first_name": new Field(
        {
          "title": "Имя",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.first_name",
          "section": "beneficiaries",
          "rules": {"required": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "middle_name": new Field(
        {
          "title": "Отчество",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.middle_name",
          "section": "beneficiaries",
          "rules": {"required": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "gender": new Field(
        {
          "title": "Пол",
          "component": "Specific/YoGenderSelect",
          "model": "bid.principal.beneficiaries.*.gender",
          "section": "beneficiaries",
          "rules": {"required": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "marital_status": new Field(
        {
          "title": "Семейное положение",
          "component": "Specific/YoMaritalStatusSelect",
          "model": "bid.principal.beneficiaries.*.marital_status",
          "section": "beneficiaries",
          "rules": {"required": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "defaultValue": MaritalStatusEnum.UNMARRIED.getId(),
        }
      ),
      "inn": new Field(
        {
          "title": "ИНН",
          "component": "Specific/YoInn",
          "model": "bid.principal.beneficiaries.*.inn",
          "rules": {"required": true},
          "watcher": index => this.conditionService.watcher.watchBeneficiaryInn(index),
          "section": "beneficiaries",
        }
      ),
      "share": new Field(
        {
          "title": "Доля в бизнесе",
          "component": "Specific/YoShare",
          "model": "bid.principal.beneficiaries.*.share",
          "rules": {"required": true},
          "section": "beneficiaries",
          "placeholder": "Введите долю",
          "disabled": index => this.conditionService.disableConditions.beneficiaryShareInputDisabled(index),
        }
      ),
      "position": new Field(
        {
          "title": "Должность",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.position",
          "section": "beneficiaries",
          "rules": {"required": true, "onlyCyrillic": true,},
          "hidden": index => !this.conditionService.displayConditions.displayBeneficiaryPosition(index),
        }
      ),
      "snils": new Field(
        {
          "title": "СНИЛС",
          "component": "Specific/YoSnils",
          "model": "bid.principal.beneficiaries.*.snils",
          "rules": {validSnils: true, required: true},
          "section": "beneficiaries",
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "contact_phone_secondary": new Field(
        {
          "title": "Телефон (мобильный)",
          "component": "Specific/YoPhone",
          "model": "bid.principal.beneficiaries.*.contact_phone_secondary",
          "section": "beneficiaries",
          "rules": {"phoneWithoutMultiRepetitions": true, "validPhone": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "citizenship": new Field(
        {
          "title": "Гражданство",
          "component": "Specific/YoCountrySelect",
          "model": "bid.principal.beneficiaries.*.citizenship",
          "section": "beneficiaries",
          "rules": {"required": true},
          "initialValue": CountriesEnum.COUNTRY_RU.getTitle(),
          "defaultValue": CountriesEnum.COUNTRY_RU.getTitle(),
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "watcher": index => this.conditionService.watcher.watchBeneficiaryCitizenship(index),
          "misc": {"subSection": "document-info"},
        }
      ),
      "power_document.issue_date": new Field(
        {
          "title": "Дата предоставления полномочий",
          "component": "YoDate",
          "model": "bid.principal.beneficiaries.*.power_document.issue_date",
          "rules": {"required": true, "notFuture": true, "notTooOld": true},
          "section": "beneficiaries",
          "placeholder": "Введите дату",
          "hidden": index => !this.conditionService.displayConditions.displayBeneficiaryPowerDocument(index),
        }
      ),
      "power_document.end_date": new Field(
        {
          "title": "Срок действия полномочий",
          "component": "YoDate",
          "model": "bid.principal.beneficiaries.*.power_document.end_date",
          "rules": {"required": true, "notTooOld": true},
          "section": "beneficiaries",
          "hidden": index => !this.conditionService.displayConditions.displayBeneficiaryPowerDocument(index),
          "misc": {"subSection": "document-info"},
        }
      ),
      "document_type": new Field(
        {
          "title": "Документ, подтверждающий право пребывания в РФ",
          "component": "Specific/YoDocumentType",
          "model": "bid.principal.beneficiaries.*.document_type",
          "section": "beneficiaries",
          "rules": {"required": true},
          "hidden": index => !this.conditionService.displayConditions.displayBeneficiaryDocumentTypeSelect(index),
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "initialValue": DocumentTypeEnum.PASSPORT.getId(),
          "misc": {"subSection": "document-info"},
        }
      ),
      "birth_date": new Field(
        {
          "title": "Дата рождения",
          "component": "YoDate",
          "model": "bid.principal.beneficiaries.*.birth_date",
          "rules": {"required": true, "adult": true, "notTooOld": true},
          "section": "beneficiaries",
          "placeholder": "Введите дату",
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "misc": {"subSection": "document-info"},
        }
      ),
      "birth_place": new Field(
        {
          "title": "Место рождения (точно как в паспорте)",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.birth_place",
          "section": "beneficiaries",
          "rules": {"required": true, "notEmptyAddress": true, "onlyCyrillic": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "misc": {"subSection": "document-info"},
        }
      ),
      "document_series": new Field(
        {
          "title": "Серия",
          "component": "Specific/YoDocumentSeries",
          "model": "bid.principal.beneficiaries.*.document_series",
          "rules": index => this.conditionService.rules.beneficiaryDocumentSeriesRule(index),
          "section": "beneficiaries",
          "placeholder": "Введите серию",
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "misc": {"subSection": "document-info"},
        }
      ),
      "document_number": new Field(
        {
          "title": "Номер",
          "component": "Specific/YoDocumentNumber",
          "model": "bid.principal.beneficiaries.*.document_number",
          "rules": index => this.conditionService.rules.beneficiaryDocumentNumberRule(index),
          "section": "beneficiaries",
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "misc": {"subSection": "document-info"},
        }
      ),
      "document_date": new Field(
        {
          "title": "Дата выдачи",
          "component": "YoDate",
          "model": "bid.principal.beneficiaries.*.document_date",
          "rules": {"required": true, "notFuture": true, "notTooOld": true},
          "section": "beneficiaries",
          "placeholder": "Введите дату",
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "misc": {"subSection": "document-info"},
        }
      ),
      "document_code": new Field(
        {
          "title": "Код подразделения",
          "component": "Specific/YoDaDataFms",
          "model": "bid.principal.beneficiaries.*.document_code",
          "section": "beneficiaries",
          "rules": {"required": true},
          "listener": index => this.conditionService.componentListener.listenBeneficiaryDocumentCode(index),
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "misc": {"subSection": "document-info"},
        }
      ),
      "document_issued": new Field(
        {
          "title": "Кем выдан",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.document_issued",
          "section": "beneficiaries",
          "rules": {"required": true, "onlyCyrillic": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "misc": {"subSection": "document-info"},
        }
      ),
      "basis_of_authority": new Field(
        {
          "title": "Основание полномочий",
          "component": "Specific/YoBasisOfAuthoritySelect",
          "model": "bid.principal.beneficiaries.*.basis_of_authority",
          "section": "beneficiaries",
          "rules": {"required": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "address": new Field(
        {
          "title": "Адрес места жительства (регистрации)",
          "component": "Specific/YoDaData",
          "model": "bid.principal.beneficiaries.*.address",
          "section": "beneficiaries",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true,},
          "initialValue": {},
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
          "watcher": index => this.conditionService.watcher.watchBeneficiaryAddressInput(index),
        }
      ),
      "real_address": new Field(
        {
          "title": "Фактический адрес – адрес местонахождения",
          "component": "Specific/YoDaData",
          "model": "bid.principal.beneficiaries.*.real_address",
          "section": "beneficiaries",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true},
          "disabled": index => this.conditionService.disableConditions.beneficiaryRealAddressDisabled(index),
          "watcher": index => this.conditionService.watcher.watchBeneficiaryRealAddressInput(index),
        }
      ),
      "is_real_address_equals_address": new Field(
        {
          "title": "Совпадает с адресом регистрации",
          "component": "YoCheckbox",
          "model": "bid.principal.beneficiaries.*.is_real_address_equals_address",
          "section": "beneficiaries",
          "hidden": index => !this.conditionService.displayConditions.displayBeneficiaryIsRealAddressEqualsAddress(index),
          "watcher": index => this.conditionService.watcher.watchBeneficiaryRealAddressEqualCheckbox(index),
          "isImmediateWatcher": true,
          "boundModel": "bid.principal.beneficiaries.*.real_address",
          "forceInclude": true,
          "bankSlugs": index => this.conditionService.valueConditions.beneficiaryRealAddressBankSlugs(index),
          "disabled": index => this.conditionService.disableConditions.beneficiaryIsRealAddressEqualsAddressDisabled(index),
        }
      ),
      "is_public_person": new Field(
        {
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.beneficiaries.*.is_public_person",
          "section": "beneficiaries",
          "rules": {"required": true},
          "initialValue": false,
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "is_guarantor": new Field(
        {
          "title": "Является поручителем",
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.beneficiaries.*.is_guarantor",
          "section": "beneficiaries",
          "rules": {"required": true},
          "initialValue": false,
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "contact_phone": new Field(
        {
          "title": "Контактный телефон",
          "component": "Specific/YoPhone",
          "model": "bid.principal.beneficiaries.*.contact_phone",
          "section": "beneficiaries",
          "rules": {"required": true, "phoneWithoutMultiRepetitions": true, "validPhone": true},
        }
      ),
      "contact_email": new Field(
        {
          "title": "Контактный email",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.contact_email",
          "rules": {"required": true, "email": true},
          "section": "beneficiaries",
        }
      ),
      "executive.fio": new Field(
        {
          "title": "ФИО должностного лица",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.executive.fio",
          "section": "beneficiaries",
          "rules": {"required": true},
          "hidden": index => !this.conditionService.displayConditions.displayBeneficiaryPublicRelativeInputs(index),
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "executive.position": new Field(
        {
          "title": "Занимаемая должность, наименование и адрес работодателя",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.executive.position",
          "section": "beneficiaries",
          "rules": {"required": true},
          "hidden": index => !this.conditionService.displayConditions.displayBeneficiaryPublicRelativeInputs(index),
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "executive.relationship": new Field(
        {
          "title": "Степень родства либо статус (супруг/супруга)",
          "component": "YoInput",
          "model": "bid.principal.beneficiaries.*.executive.relationship",
          "section": "beneficiaries",
          "rules": {"required": true},
          "hidden": index => !this.conditionService.displayConditions.displayBeneficiaryPublicRelativeInputs(index),
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
      "other_boards_of_directors": new Field(
        {
          "title": "Участие в Совете директоров в других организациях",
          "component": "Specific/YoYesNoRadio",
          "model": "bid.principal.beneficiaries.*.other_boards_of_directors",
          "section": "beneficiaries",
          "initialValue": false,
          "disabled": index => this.conditionService.disableConditions.beneficiaryInputDisabled(index),
        }
      ),
    },
    "shareholders": {
      "full_name": new Field(
        {
          "title": "ФИО / Наименование",
          "component": "YoInput",
          "model": "bid.principal.shareholders.*.full_name",
          "section": "shareholders",
          "rules": {"required": true}
        }
      ),
      "inn": new Field(
        {
          "title": "ИНН",
          "component": "Specific/YoInn",
          "model": "bid.principal.shareholders.*.inn",
          "rules": {"required": true, "validInn": true},
          "section": "shareholders",
          "disabled": index => this.conditionService.disableConditions.shareholderInnDisabled(index),
          "watcher": index => this.conditionService.watcher.watchShareholderInn(index),
        }
      ),
      "kpp": new Field(
        {
          "title": "КПП",
          "component": "YoInput",
          "model": "bid.principal.shareholders.*.kpp",
          "rules": {"required": true},
          "section": "shareholders",
          "hidden": index => !this.conditionService.displayConditions.displayShareholderKpp(index),
        }
      ),
      "ogrn": new Field(
        {
          "title": "ОГРН учредителя",
          "component": "YoInput",
          "model": "bid.principal.shareholders.*.ogrn",
          "rules": {"required": true},
          "section": "shareholders",
          "hidden": index => !this.conditionService.displayConditions.displayShareholderOgrn(index),
        }
      ),
      "is_resident": new Field(
        {
          "title": "Резидент РФ",
          "component": "Specific/YoYesNoSelect",
          "model": "bid.principal.shareholders.*.is_resident",
          "section": "shareholders",
          "rules": {"required": true},
          "defaultValue": true,
        }
      ),
      "address": new Field(
        {
          "title": "Адрес места жительства (регистрации)",
          "component": "Specific/YoDaData",
          "model": "bid.principal.shareholders.*.address",
          "section": "shareholders",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true,},
          "hidden": index => !this.conditionService.displayConditions.displayShareholderAddress(index),
          "watcher": index => this.conditionService.watcher.watchShareholderAddressInput(index),
        }
      ),
      "real_address": new Field(
        {
          "title": "Фактический адрес – адрес местонахождения",
          "component": "Specific/YoDaData",
          "model": "bid.principal.shareholders.*.real_address",
          "section": "shareholders",
          "rules": {"required": true, "notEmptyAddress": true, "isVerifiedAddress": true},
          "hidden": index => !this.conditionService.displayConditions.displayShareholderRealAddress(index),
          "disabled": index => this.conditionService.disableConditions.shareholderRealAddressDisabled(index),
        }
      ),
      "is_real_address_equals_address": new Field(
        {
          "title": "Совпадает с адресом регистрации",
          "component": "YoCheckbox",
          "model": "bid.principal.shareholders.*.is_real_address_equals_address",
          "section": "shareholders",
          "hidden": index => !this.conditionService.displayConditions.displayShareholderRealAddressEqualsAddressCheckbox(index),
          "watcher": index => this.conditionService.watcher.watchShareholderRealAddressEqualCheckbox(index),
          "boundModel": "bid.principal.shareholders.*.real_address",
        }
      ),
      "contact_phone": new Field(
        {
          "title": "Контактный телефон",
          "component": "Specific/YoPhone",
          "model": "bid.principal.shareholders.*.contact_phone",
          "rules": {"required": true, "phoneWithoutMultiRepetitions": true, "validPhone": true},
          "section": "shareholders",
          "hidden": index => !this.conditionService.displayConditions.displayShareholderContactPhone(index),
        }
      ),
      "contact_email": new Field(
        {
          "title": "Контактный email",
          "component": "YoInput",
          "model": "bid.principal.shareholders.*.contact_email",
          "rules": {"required": true, "email": true},
          "section": "shareholders",
          "hidden": index => !this.conditionService.displayConditions.displayShareholderContactEmail(index),
        }
      ),
      "citizenship": new Field(
        {
          "title": "Гражданство",
          "component": "Specific/YoCountrySelect",
          "model": "bid.principal.shareholders.*.citizenship",
          "section": "shareholders",
          "rules": {"required": true},
          "initialValue": CountriesEnum.COUNTRY_RU.getTitle(),
          "hidden": index => this.conditionService.displayConditions.displayShareholderOgrn(index),
        }
      ),
      "birth_date": new Field(
        {
          "title": "Дата рождения",
          "component": "YoDate",
          "model": "bid.principal.shareholders.*.birth_date",
          "rules": {"required": true, "adult": true, "notTooOld": true},
          "section": "shareholders",
          "placeholder": "Введите дату",
          "hidden": index => !this.conditionService.displayConditions.displayShareholderBirthDate(index),
        }
      ),
      "birth_place": new Field(
        {
          "title": "Место рождения (точно как в паспорте)",
          "component": "YoInput",
          "model": "bid.principal.shareholders.*.birth_place",
          "section": "shareholders",
          "rules": {"required": true, "notEmptyAddress": true, "onlyCyrillic": true},
          "hidden": index => !this.conditionService.displayConditions.displayShareholderBirthPlace(index),
        }
      ),
      "document_series": new Field(
        {
          "title": "Серия",
          "component": "Specific/YoDocumentSeries",
          "model": "bid.principal.shareholders.*.document_series",
          "rules": {"required": true},
          "section": "shareholders",
          "placeholder": "Введите серию",
          "hidden": index => !this.conditionService.displayConditions.displayShareholderDocumentSeries(index),
        }
      ),
      "document_number": new Field(
        {
          "title": "Номер",
          "component": "Specific/YoDocumentNumber",
          "model": "bid.principal.shareholders.*.document_number",
          "rules": {"required": true},
          "section": "shareholders",
          "hidden": index => !this.conditionService.displayConditions.displayShareholderDocumentNumber(index),
        }
      ),
      "document_date": new Field(
        {
          "title": "Дата выдачи",
          "component": "YoDate",
          "model": "bid.principal.shareholders.*.document_date",
          "rules": {"required": true, "notFuture": true, "notTooOld": true},
          "section": "shareholders",
          "placeholder": "Введите дату",
          "hidden": index => !this.conditionService.displayConditions.displayShareholderDocumentDate(index),
        }
      ),
      "document_code": new Field(
        {
          "title": "Код подразделения",
          "component": "Specific/YoDaDataFms",
          "model": "bid.principal.shareholders.*.document_code",
          "section": "shareholders",
          "rules": {"required": true},
          "hidden": index => !this.conditionService.displayConditions.displayShareholderDocumentCode(index),
        }
      ),
      "document_issued": new Field(
        {
          "title": "Кем выдан",
          "component": "YoInput",
          "model": "bid.principal.shareholders.*.document_issued",
          "section": "shareholders",
          "rules": {"required": true, "onlyCyrillic": true},
          "hidden": index => !this.conditionService.displayConditions.displayShareholderDocumentIssued(index),
        }
      ),
      "share.percentagePlain": new Field(
        {
          "title": "Доля участия, %",
          "component": "Specific/YoShare",
          "model": "bid.principal.shareholders.*.share.percentagePlain",
          "section": "shareholders",
          "rules": () => this.conditionService.rules.shareholderShareRules(),
          "placeholder": "Введите долю",
          "watcher": index => this.conditionService.watcher.watchShareholderShare(index),
        }
      ),
    },
  }


}

export default FieldList;
