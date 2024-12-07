import AbstractEnum from "../../../../api/Enums/AbstractEnum";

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
}

class DealSourceType extends AbstractEnum {
  static AGENTS = new DealProductType('AGENTS', 'Агенты')
  static DIRECT = new DealProductType('DIRECT', 'Прямой')
  static ENTRY = new DealProductType('ENTRY', 'Вход')
  static COLD_DIAL = new DealProductType('COLD_DIAL', 'Холодный обзвон')
  static RECOMMENDATIONS = new DealProductType('RECOMMENDATIONS', 'Рекомендации')
  static TS = new DealProductType('TS', 'ТС')
}

class DealSourceChannel extends AbstractEnum {
  static MANAGER = new DealSourceChannel('MANAGER', 'Создано менеджером')
  static ROBOT = new DealSourceChannel('ROBOT', 'Создано роботом')
}

export {
  DealClientType,
  DealProductType,
  DealSourceType,
  DealSourceChannel,
}
