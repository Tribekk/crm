import AbstractEnum from "../../../../api/Enums/AbstractEnum";

class CrmEventEnum extends AbstractEnum {
  static DEAL_CREATED = new CrmEventEnum('deal-created', 'Сделка создана')
  static DEAL_UPDATED = new CrmEventEnum('deal-updated', 'Сделка обновлена')
  static DEAL_COMMISSION_UPDATED = new CrmEventEnum('deal-commission-updated', 'Комиссия обновлена')
  static DEAL_COMMENT = new CrmEventEnum('deal-comment', 'Комментарий к сделке')
  static COMPANY_CREATED = new CrmEventEnum('company-created', 'Компания создана')
  static COMPANY_UPDATED = new CrmEventEnum('company-updated', 'Компания обновлена')
  static COMPANY_COMMENT = new CrmEventEnum('company-comment', 'Комментарий к компании')
  static LOG_RECORD = new CrmEventEnum('log-record', 'Событие')
  static TASK = new CrmEventEnum('task', 'Задача')
  static TASK_LOG_RECORD = new CrmEventEnum('task-log-record', 'Событие в задаче')
  static TASK_COMMENT = new CrmEventEnum('task-comment', 'Комментарий к задаче')
  static BID_CREATED = new CrmEventEnum('bid-created', 'Заявка создана')
  static BID_STATUS_CHANGE = new CrmEventEnum('bid-status-change', 'Изменён статус заявки')
}

class CompanySourceType extends AbstractEnum {
  static BROKER = new CompanySourceType('BROKER', 'Брокер')
  static CRM_COMPANY = new CompanySourceType('CRM_COMPANY', 'Компании CRM')
}

class DealClientType extends AbstractEnum {
  static NEW_CLIENT = new DealClientType('NEW_CLIENT', 'Новый')
  static RETURNED_CLIENT = new DealClientType('RETURNED_CLIENT', 'Вернувшийся')
  static PAYMENT_PERFORMED = new DealClientType('PAYMENT_PERFORMED', 'Была оплата')
}

class DealProductType extends AbstractEnum {
  static FZ_44 = new DealProductType('FZ_44', '44-ФЗ')
  static FZ_223 = new DealProductType('FZ_223', '223-ФЗ')
  static FZ_615 = new DealProductType('FZ_615', '615-ФЗ')
  static KBG = new DealProductType('KBG', 'КБГ')
  static CREDIT = new DealProductType('CREDIT', 'Кредит')
  static TZ = new DealProductType('TZ', 'ТЗ')
  static INSURANCE = new DealProductType('INSURANCE', 'Страховка')
}

class DealSourceType extends AbstractEnum {
  static AGENTS = new DealProductType('AGENTS', 'Агенты')
  static DIRECT = new DealProductType('DIRECT', 'Прямой')
  static ENTRY = new DealProductType('ENTRY', 'Вход')
  static ENTRY_22 = new DealProductType('ENTRY_22', 'Вход до 2022')
  static COLD_DIAL = new DealProductType('COLD_DIAL', 'Холодный обзвон')
  static RECOMMENDATIONS = new DealProductType('RECOMMENDATIONS', 'Рекомендации')
  static AGENTS_ROP = new DealProductType('AGENTS_ROP', 'Агент РОП')
  static RECOMMENDATIONS_ROP = new DealProductType('RECOMMENDATIONS_ROP', 'Рекомендации РОП')
  static DIRECT_ROP = new DealProductType('DIRECT_ROP', 'Прямой РОП')
}

class DealIssuedChannel extends AbstractEnum {
  static AGENT = new DealIssuedChannel('AGENT', 'Платеж на агента')
  static A_PLAN = new DealIssuedChannel('A_PLAN', 'А-план', 'А-план', true)
  static AK_BARS = new DealIssuedChannel('AK_BARS',   'Ак Барс')
  static AL_FA_BANK_PRYAMOJ = new DealIssuedChannel('AL_FA_BANK_PRYAMOJ', 'Альфа-банк (Прямой)')
  static GPB_AVTO_LIZING = new DealIssuedChannel('GPB_AVTO_LIZING', 'ГПБ АвтоЛизинг')
  static BANKOR = new DealIssuedChannel('BANKOR', 'БАНКОР')
  static AL_FA_BANK_LIZING = new DealIssuedChannel('AL_FA_BANK_LIZING', 'Альфа-банк (Лизинг)')
  static AL_FA_BANK_KORP = new DealIssuedChannel('AL_FA_BANK_KORP', 'Альфа-банк (Корп)')
  static EKSPO = new DealIssuedChannel('EKSPO', 'Экспо', 'Экспо', true)
  static BANK_KAZANI = new DealIssuedChannel('BANK_KAZANI', 'Банк Казани')
  static BANGARA_TKB_BANK = new DealIssuedChannel('BANGARA_TKB_BANK', 'БАНГАРА (ТКБ банк)')
  static BANKON = new DealIssuedChannel('BANKON', 'БАНКОН')
  static VBC = new DealIssuedChannel('VBC', 'ВБЦ')
  static VTB = new DealIssuedChannel('VTB', 'ВТБ')
  static VELES_TENDER = new DealIssuedChannel('VELES_TENDER', 'Велес Тендер', 'Велес Тендер', true)
  static VLADBIZNESBANK = new DealIssuedChannel('VLADBIZNESBANK', 'ВЛАДБИЗНЕСБАНК', 'ВЛАДБИЗНЕСБАНК', true)
  static VNESHFINBANK = new DealIssuedChannel('VNESHFINBANK', 'ВНЕШФИНБАНК')
  static GPB = new DealIssuedChannel('GPB', 'ГПБ (ТЛ_ФИН)')
  static GOSOBLAKO = new DealIssuedChannel('GOSOBLAKO', 'ГОСОБЛАКО')
  static GUDFIN = new DealIssuedChannel('GUDFIN', 'Гудфин')
  static DERZHAVA = new DealIssuedChannel('DERZHAVA', 'ДЕРЖАВА')
  static DELO_BANK = new DealIssuedChannel('DELO_BANK', 'ДЕЛО БАНК')
  static DOM_TZ = new DealIssuedChannel('DOM_TZ', 'ДОМ ТЗ', 'ДОМ ТЗ', true)
  static ZETTA_STRAHOVANIE = new DealIssuedChannel('ZETTA_STRAHOVANIE', 'ЗЕТТА-СТРАХОВАНИЕ')
  static ZENIT = new DealIssuedChannel('ZENIT', 'Зенит')
  static INGOSSTRAH_BANK = new DealIssuedChannel('INGOSSTRAH_BANK', 'Ингосстрах банк')
  static KUBAN_KREDIT = new DealIssuedChannel('KUBAN_KREDIT', 'КУБАНЬ КРЕДИТ')
  static LEVOBEREZHNYJ_BANK = new DealIssuedChannel('LEVOBEREZHNYJ_BANK', 'ЛЕВОБЕРЕЖНЫЙ БАНК')
  static LOKOBANK = new DealIssuedChannel('LOKOBANK', 'ЛокоБанк')
  static METALLINVESTBANK = new DealIssuedChannel('METALLINVESTBANK', 'Металлинвестбанк')
  static METKOM = new DealIssuedChannel('METKOM', 'МЕТКОМ')
  static MULTI_BANK = new DealIssuedChannel('MULTI_BANK', 'Мульти банк')
  static ELFIN = new DealIssuedChannel('ELFIN', 'Elfin')
  static MKK_MIKRO_KAPITAL = new DealIssuedChannel('MKK_MIKRO_KAPITAL', 'МКК МИКРО КАПИТАЛ', 'МКК МИКРО КАПИТАЛ', true)
  static MKK_PAPA_FINANS = new DealIssuedChannel('MKK_PAPA_FINANS', 'Папа Финанс')
  static MINBANK = new DealIssuedChannel('MINBANK', 'МинБАНК')
  static MODUL_BANK = new DealIssuedChannel('MODUL_BANK', 'МОДУЛЬ БАНК', 'МОДУЛЬ БАНК', true)
  static MOSKOMBANK = new DealIssuedChannel('MOSKOMBANK', 'Москомбанк', 'Москомбанк', true)
  static MOSKOMMERCBANK = new DealIssuedChannel('MOSKOMMERCBANK', 'Москоммерцбанк', 'Москоммерцбанк', true)
  static MSP = new DealIssuedChannel('MSP', 'МСП')
  static MTS_BANK = new DealIssuedChannel('MTS_BANK', 'МТС банк', 'МТС банк', true)
  static MFK_FORDEVIND_ZAJMY = new DealIssuedChannel('MFK_FORDEVIND_ZAJMY', 'МФК "ФОРДЕВИНД" ЗАЙМЫ')
  static NS_BANK = new DealIssuedChannel('NS_BANK', 'НС БАНК')
  static POCHTA_BANK = new DealIssuedChannel('POCHTA_BANK', 'Почта банк')
  static PRIMSOCBANK = new DealIssuedChannel('PRIMSOCBANK', 'ПРИМСОЦБАНК')
  static PROMSVYAZ_BANK_TL_FIN = new DealIssuedChannel('PROMSVYAZ_BANK_TL_FIN', 'Промсвязьбанк (ТЛ_ФИН)')
  static PSB_KREDITY = new DealIssuedChannel('PSB_KREDITY', 'ПСБ КРЕДИТЫ')
  static REALIST_BANK = new DealIssuedChannel('REALIST_BANK', 'Реалист Банк')
  static ROSBANK_RKO = new DealIssuedChannel('ROSBANK_RKO', 'Росбанк (РКО)')
  static RUSSKIJ_STANDART_BANK = new DealIssuedChannel('RUSSKIJ_STANDART_BANK', 'РУССКИЙ СТАНДАРТ БАНК', 'РУССКИЙ СТАНДАРТ БАНК', true)
  static YOFIN = new DealIssuedChannel('YOFIN', 'YoFin')
  static BANK_RUSSKIJ_STANDART = new DealIssuedChannel('BANK_RUSSKIJ_STANDART', 'Банк Русский стандарт', 'Банк Русский стандарт', true)
  static ROSSIYA = new DealIssuedChannel('ROSSIYA', 'Россия', 'Россия', true)
  static RUSNARBANK = new DealIssuedChannel('RUSNARBANK', 'Руснарбанк')
  static SBERBANK = new DealIssuedChannel('SBERBANK', 'СБЕРБАНК')
  static SGB = new DealIssuedChannel('SGB', 'СГБ (Прямой)')
  static SRAVNI_RU = new DealIssuedChannel('SRAVNI_RU', 'СРАВНИ РУ')
  static SOLIDARNOST_ = new DealIssuedChannel('SOLIDARNOST_', 'СОЛИДАРНОСТЬ', 'СОЛИДАРНОСТЬ', true)
  static STRAHOVOJ_GARANT = new DealIssuedChannel('STRAHOVOJ_GARANT', 'Страховой гарант', 'Страховой гарант', true)
  static SIMBA = new DealIssuedChannel('SIMBA', 'Симба')
  static TELEDOK = new DealIssuedChannel('TELEDOK', 'ТЕЛЕДОК')
  static TENDERTEKH = new DealIssuedChannel('TENDERTEKH', 'ТЕНДЕРТЕХ')
  static TENDERHAB = new DealIssuedChannel('TENDERHAB', 'ТЕНДЕРХАБ')
  static INTERPROM = new DealIssuedChannel('INTERPROM', 'Интерпром', 'Интерпром', true)
  static SBI = new DealIssuedChannel('SBI', 'SBI')
  static TENDERHELP = new DealIssuedChannel('TENDERHELP', 'Тендерхелп')
  static TINKOF_BANK = new DealIssuedChannel('TINKOF_BANK', 'Тинькоф банк')
  static URAL_FD = new DealIssuedChannel('URAL_FD', 'УРАЛ ФД', 'УРАЛ ФД', true)
  static FENIKS = new DealIssuedChannel('FENIKS', 'Феникс')
  static FINTENDER_SOVKOMBANK = new DealIssuedChannel('FINTENDER_SOVKOMBANK', 'Финтендер (СОВКОМБАНК)')
  static DOCPLAT_PLATFORMA = new DealIssuedChannel('DOCPLAT_PLATFORMA', 'DocPlat Платформа')
  static FINUP = new DealIssuedChannel('FINUP', 'FinUp')
  static FINLEO = new DealIssuedChannel('FINLEO', 'FinLeo')
  static LIKEBG = new DealIssuedChannel('LIKEBG', 'LikeBG')
  static BBR = new DealIssuedChannel('BBR', 'ББР')
  static AK_BARS_LIZING = new DealIssuedChannel('AK_BARS_LIZING', 'АкБарс (Лизинг)')
  static GOOD_FIN = new DealIssuedChannel('GOOD_FIN', 'ГудФин')
  static DOC_PLAT = new DealIssuedChannel('DOC_PLAT', 'DocPlat')
  static JET_LEND = new DealIssuedChannel('JET_LEND', 'JetLеnd')
  static BIZBOOT = new DealIssuedChannel('BIZBOOT', 'Bizboot (ТПП Финанс)')
}

class DealSourceChannel extends AbstractEnum {
  static MANAGER = new DealSourceChannel('MANAGER', 'Создано менеджером')
  static ROBOT = new DealSourceChannel('ROBOT', 'Создано роботом')
}

class DealProfileType extends AbstractEnum {
  static SAMORUKOVA = new DealProfileType('SAMORUKOVA', 'ИП Саморукова')
  static BR = new DealProfileType('BR', 'БР')
  static FKC = new DealProfileType('FKC', 'ФКЦ')
  static RALNIKOVA = new DealProfileType('RALNIKOVA', 'ИП Ральникова')
  static DIRECT = new DealProfileType('DIRECT', 'Прямой')
}

class DealAgentPaymentStatus extends AbstractEnum {
  static PAID = new DealAgentPaymentStatus('PAID', 'Оплачен')
  static PART = new DealAgentPaymentStatus('PART', 'Частично оплачен')
  static NOT = new DealAgentPaymentStatus('NOT', 'Не оплачен')
}

export {
  CrmEventEnum,
  CompanySourceType,
  DealClientType,
  DealProductType,
  DealSourceType,
  DealIssuedChannel,
  DealSourceChannel,
  DealProfileType,
  DealAgentPaymentStatus,
}
