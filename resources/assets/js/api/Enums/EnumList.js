import AbstractEnum from './AbstractEnum';
import UserTypes from './UserTypeEnum';
import moment from "moment";

class MonthsEnum extends AbstractEnum {
  static JANUARY = new MonthsEnum(1, 'Январь');
  static FEBRUARY = new MonthsEnum(2, 'Февраль');
  static MARCH = new MonthsEnum(3, 'Март');
  static APRIL = new MonthsEnum(4, 'Апрель');
  static MAY = new MonthsEnum(5, 'Май');
  static JUNE = new MonthsEnum(6, 'Июнь');
  static JULY = new MonthsEnum(7, 'Июль');
  static AUGUST = new MonthsEnum(8, 'Август');
  static SEPTEMBER = new MonthsEnum(9, 'Сентябрь');
  static OCTOBER = new MonthsEnum(10, 'Октябрь');
  static NOVEMBER = new MonthsEnum(11, 'Ноябрь');
  static DECEMBER = new MonthsEnum(12, 'Декабрь');
}

class PeriodsEnum extends AbstractEnum {
  static TODAY = new PeriodsEnum('TODAY', 'Сегодня');
  static YESTERDAY = new PeriodsEnum('YESTERDAY', 'Вчера');
  static WEEK = new PeriodsEnum('WEEK', 'Неделя');
  static MONTH = new PeriodsEnum('MONTH', 'Месяц');
  static CUSTOM = new PeriodsEnum('CUSTOM', 'Период');

  getFromAndToDate(from, to) {
    switch (this.id) {
      case 'TODAY':
        return {
          from: moment(new Date()).add(-1, 'd').format('YYYY-MM-DD'),
          to: moment(new Date()).format('YYYY-MM-DD'),
        };
      case 'YESTERDAY':
        return {
          from: moment(new Date()).add(-2, 'd').format('YYYY-MM-DD'),
          to: moment(new Date()).add(-1, 'd').format('YYYY-MM-DD'),
        };
      case 'WEEK':
        return {
          from: moment(new Date()).startOf('week').add(1, 'd').format('YYYY-MM-DD'),
          to: moment(new Date()).endOf('week').add(1, 'd').format('YYYY-MM-DD'),
        };
      case 'MONTH':
        return {
          from: moment(new Date()).startOf('month').format('YYYY-MM-DD'),
          to: moment(new Date()).endOf('month').format('YYYY-MM-DD'),
        };
    }
    return {from, to};
  }
}

class IssuedPortal extends AbstractEnum {
  static YOFIN = new IssuedPortal('yofin', 'YoFin');
}

class DocumentTypeEnum extends AbstractEnum {
  static PASSPORT = new DocumentTypeEnum('PASSPORT', 'Паспорт');
  static MIGRATION = new DocumentTypeEnum('MIGRATION', 'Миграционная карта');
  static RESIDENCE = new DocumentTypeEnum('RESIDENCE', 'Вид на жительство');
  static TEMPORARY = new DocumentTypeEnum('TEMPORARY', 'Временное разрешение');
  static OTHER = new DocumentTypeEnum('OTHER', 'Иной документ');
}

class BidStatusEnum extends AbstractEnum {
  static STATUS_PRESCORE_DECLINED = new BidStatusEnum(12, 'Не допущена');
  static NOT_COMPLETED = new BidStatusEnum(1, 'Выбор банка');
  static STATUS_DRAFT = new BidStatusEnum(2, 'Черновик');
  static STATUS_PASSED_TO_BANK = new BidStatusEnum(3, 'Направлена');
  static STATUS_REVIEW = new BidStatusEnum(20, 'Рассмотрение');
  static STATUS_RETURNED_TO_REWORK = new BidStatusEnum(13, 'Доработка');
  static STATUS_PROPOSAL_PREPARATION = new BidStatusEnum(4, 'Подготовка условий');
  static STATUS_PROPOSAL_SENT = new BidStatusEnum(5, 'Одобрено');
  static STATUS_MATCHING = new BidStatusEnum(19, 'Предложен проект');
  static STATUS_PROPOSAL_ACCEPTED = new BidStatusEnum(6, 'Принята');
  static STATUS_WAITING_SIGNING = new BidStatusEnum(15, 'Ожидает подписания');
  static STATUS_RELEASED = new BidStatusEnum(7, 'Выдана');
  static STATUS_CLIENT_DECLINED = new BidStatusEnum(10, 'Неактуальна');
  static STATUS_BANK_DECLINED = new BidStatusEnum(11, 'Отказ');
  static STATUS_CLOSED = new BidStatusEnum(16, 'Истекла');
  static STATUS_REMOVED = new BidStatusEnum(18, 'Удалена');
  static STATUS_VERIFY = new BidStatusEnum(17, 'Проверка корректности');
}

class BidTypeEnum extends AbstractEnum {
  static CONTRACT = new BidTypeEnum(0, 'Исполнение обязательств');
  static TENDER = new BidTypeEnum(1, 'Тендерная гарантия');
  static AVANS = new BidTypeEnum(2, 'Возврат аванса');
  static PROVISION = new BidTypeEnum(3, 'Гарантийные обязательства');
  static CREDIT_ONCE = new BidTypeEnum(8, 'Разовый кредит');
  static CREDIT_NON_RENEWABLE = new BidTypeEnum(9, 'Невозобновляемая Кредитная Линия');
  static CREDIT_RENEWABLE = new BidTypeEnum(10, 'Возобновляемая Кредитная Линия');
  static CREDIT_FOR_CONTRACT = new BidTypeEnum(11, 'Кредит на исполнение контракта');
}

class GenderEnum extends AbstractEnum {
  static MALE = new GenderEnum('MALE', 'Мужской');
  static FEMALE = new GenderEnum('FEMALE', 'Женский');
}

class BasisOfAuthorityEnum extends AbstractEnum {
  static CHARTER = new GenderEnum('Устав', 'Устав');
  // static CERTIFICATE = new GenderEnum('CERTIFICATE', 'Свидетельство');
  static POWER_OF_ATTORNEY = new GenderEnum('Доверенность', 'Доверенность');
}

class TariffTypeEnum extends AbstractEnum {
  static RUB = new TariffTypeEnum('RUB', '₽');
  static PPA = new TariffTypeEnum('PPA', '% от суммы');
  static PPY = new TariffTypeEnum('PPY', '% годовых');
  static MIN = new TariffTypeEnum('MIN', 'минимум');

  /**
   *
   * @returns {string|*}
   */
  getShortTitle() {
    switch (this.id) {
      case 'PPA':
        return 'от суммы';
      case 'PPY':
        return 'годовых';
    }
    return this.title;
  }

  /**
   * Единица измерения
   *
   * @returns {string}
   */
  getUnit() {
    switch (this.id) {
      case 'RUB':
        return '₽';
      case 'MIN':
        return '₽';
    }
    return '%';
  }
}

class DeliveryTypeEnum extends AbstractEnum {
  static PICKUP = new DeliveryTypeEnum('PICKUP', 'Самовывоз');
  static POST = new DeliveryTypeEnum('POST', 'Почта России');
  static COURIER_CLIENT = new DeliveryTypeEnum('COURIER_CLIENT', 'Курьер клиента');
  static COURIER = new DeliveryTypeEnum('COURIER', 'Курьер банка');
  static COURIER_DHL = new DeliveryTypeEnum('COURIER_DHL', 'Курьерская служба DHL');
  static EMS_POST = new DeliveryTypeEnum('EMS_POST', 'EMS Почта России');
}

class DeliveryStatusEnum extends AbstractEnum {
  static NOT_REQUESTED = new DeliveryStatusEnum('NOT_REQUESTED', 'Не заказана доставка');
  static NEED_NOT = new DeliveryStatusEnum('NEED_NOT', 'Доставка не нужна');
  static REQUESTED = new DeliveryStatusEnum('REQUESTED', 'Доставка запрошена');
  static SENT = new DeliveryStatusEnum('SENT', 'Отправлено');
}

class UrgencyLevelEnum extends AbstractEnum {
  static DEFAULT = new DeliveryStatusEnum('DEFAULT', 'По умолчанию');
  static LEVEL_01 = new DeliveryStatusEnum('LEVEL_01', 'Срочно');
  static LEVEL_02 = new DeliveryStatusEnum('LEVEL_02', 'Очень срочно');
  static LEVEL_03 = new DeliveryStatusEnum('LEVEL_03', 'Наивысшая срочность');
}

/**
 * Тип бух. учета
 */
class AccountingTypeEnum extends AbstractEnum {
  static PERSONAL = new AccountingTypeEnum('PERSONAL', 'Единоличный исполнительный орган ведет бухгалтерский учет лично');
  static HEAD_BUH = new AccountingTypeEnum('HEAD_BUH', 'Бухгалтерский учет ведется главным бухгалтером / бухгалтерской службой');
  static THIRD_PARTY_COMPANY = new AccountingTypeEnum('THIRD_PARTY_COMPANY', 'Ведение бухгалтерского учета передано на договорных началах специализированной организации (аудиторской фирме)');
  static THIRD_PARTY_PERSONAL = new AccountingTypeEnum('THIRD_PARTY_PERSONAL', 'Ведение бухгалтерского учета передано на договорных началах бухгалтеру-специалисту (индивидуальному аудитору)');
}

/**
 * Тип залогового имущества
 */
class PledgeTypeEnum extends AbstractEnum {
  static TRANSPORT = new PledgeTypeEnum('TRANSPORT', 'Транспортные средства');
  static EQUIPMENT = new PledgeTypeEnum('EQUIPMENT', 'Оборудование');
  static MACHINERY = new PledgeTypeEnum('MACHINERY', 'Спецтехника');
  static GOODS = new PledgeTypeEnum('GOODS', 'Товары в обороте');
  static REAL_ESTATE = new PledgeTypeEnum('REAL_ESTATE', 'Недвижимость');
}

/**
 * Тип налогообложения
 */
class TaxationSystemEnum extends AbstractEnum {
  static OSNO = new TaxationSystemEnum('OSNO', 'ОСНО');
  static USN_6 = new TaxationSystemEnum('USN_6', 'УСН (6%)');
  static USN_15 = new TaxationSystemEnum('USN_15', 'УСН (15%)');
  static ENVD = new TaxationSystemEnum('ENVD', 'ЕНВД');
  static ESHN = new TaxationSystemEnum('ESHN', 'ЕСХН');
  static PATENT = new TaxationSystemEnum('PATENT', 'Патент');
  static OTHER = new TaxationSystemEnum('OTHER', 'Иное');
}

/**
 * Источник набора полей анкеты
 */
class AnketaSourceEnum extends AbstractEnum {
  static YOFIN = new TaxationSystemEnum('YOFIN', 'YoFin');
  static YOROBOT = new TaxationSystemEnum('YOROBOT', 'Домен банка');
}

/**
 * Режим отображения анкеты
 */
class AnketaDisplayTypeEnum extends AbstractEnum {
  static YOFIN = new TaxationSystemEnum('YOFIN', 'YoFin');
  static FRAME = new TaxationSystemEnum('FRAME', 'Через фрейм');
}

class SectionsStateEnum extends AbstractEnum {
  static DEFAULT = new SectionsStateEnum('DEFAULT', 'Не проверено');
  static ACCEPTED = new SectionsStateEnum('ACCEPTED', 'Принято');
  static FAIL = new SectionsStateEnum('FAIL', 'Не принято');
}

/**
 * Состояния постскоринга
 */
class PostScoringStateEnum extends AbstractEnum {
  static VALIDATION = new PostScoringStateEnum(0, 'Ошибки валидации');
  static REJECTED = new PostScoringStateEnum(1, 'Отказ');
  static ERROR = new PostScoringStateEnum(2, 'Непредвиденная ошибка');
  static SUCCESS = new PostScoringStateEnum(3, 'Успех');
  static NOTIFICATION = new PostScoringStateEnum(4, 'Уведомления');
}

/**
 * Возможные действия при получении состояния постскоринга
 */
class PostScoringActionEnum extends AbstractEnum {
  static REFRESH_BALANCES = new PostScoringActionEnum(0, 'Рефреш балансов');
  static REFRESH_BID = new PostScoringActionEnum(1, 'Рефреш заявки');
}

class DiscountRequestStatusEnum extends AbstractEnum {
  static REQUESTED = new DiscountRequestStatusEnum('REQUESTED', 'Скидка запрошена');
  static APPROVED = new DiscountRequestStatusEnum('APPROVED', 'Скидка согласована');
  static DECLINED = new DiscountRequestStatusEnum('DECLINED', 'Скидка отклонена');
}

/**
 * Семейное положение
 */
class MaritalStatusEnum extends AbstractEnum {
  static WIDOW = new MaritalStatusEnum('WIDOW', 'Вдовец/Вдова');
  static DELUTED = new MaritalStatusEnum('DELUTED', 'Разведен(а)');
  static UNMARRIED = new MaritalStatusEnum('UNMARRIED', 'Холост/Незамужем');
  static CIVIL_MARRIAGE = new MaritalStatusEnum('CIVIL_MARRIAGE', 'Гражданский брак');
  static MARRIED = new MaritalStatusEnum('MARRIED', 'Женат/Замужем');
}

class SellingTaskStatusEnum extends AbstractEnum {
  static OPENED = new SellingTaskStatusEnum('OPENED', 'Открыта');
  static FINISHED = new SellingTaskStatusEnum('FINISHED', 'Выполнена');
}

/**
 * Высший орган управления(FarZoom)
 */
class SupremeGoverningBodyEnum extends AbstractEnum {
  static GENERAL_MEETING_OF_PARTICIPANTS = new PostScoringActionEnum('Единственный участник(один участник с долей 100%)', 'Единственный участник(один участник с долей 100%)');
  static GENERAL_MEETING_OF_PARTICIPANTS_MULTI = new PostScoringActionEnum('Общее собрание участников(несколько участников)', 'Общее собрание участников(несколько участников)');
  static INDIVIDUAL_ENTREPRENEUR = new PostScoringActionEnum('Индивидуальный предприниматель', 'Индивидуальный предприниматель');
  static GENERAL_MEETING_OF_SHAREHOLDERS_MULTI = new PostScoringActionEnum('Общее собрание акционеров(несколько акционеров)', 'Общее собрание акционеров(несколько акционеров)');
  static SOLE_SHAREHOLDER = new PostScoringActionEnum('Единственный акционер(один акционер с долей 100%)', 'Единственный акционер(один акционер с долей 100%)');
}

class OversupplyReasonEnum extends AbstractEnum {
  static REPLACEMENT = new OversupplyReasonEnum('replacement', 'Замена способа обеспечения на банковскую гарантию');
  static REVOKE = new OversupplyReasonEnum('revoke', 'У банка-гаранта отозвана лицензия');
}

class UserTypeEnum extends AbstractEnum {
  static TYPE_ENTITY = new UserTypeEnum(UserTypes.TYPE_ENTITY.key, UserTypes.TYPE_ENTITY.title);
  static TYPE_EMPLOYEE = new UserTypeEnum(UserTypes.TYPE_EMPLOYEE.key, UserTypes.TYPE_EMPLOYEE.title);
}

class ContractTypeEnum extends AbstractEnum {
  static PUBLIC = new ContractTypeEnum(0, 'Банковская гарантия', 'БГ');
  static CREDIT_BANK = new ContractTypeEnum(7, 'Кредит на исполнение контракта', 'КИК');
  static KG = new ContractTypeEnum(13, 'Коммерческая гарантия', 'КГ');
  static CREDIT_FOR_FUNDS_REFILL = new ContractTypeEnum(11, 'Кредит на пополнение оборотных средств', 'КОС');
  static CORPORATE = new ContractTypeEnum(17, 'Корпоративная банковская гарантия', 'КорпБГ');
  static CORPORATE_CREDIT = new ContractTypeEnum(18, 'Корпоративный кредит', 'КорпКредит');
  static LEASING = new ContractTypeEnum(19, 'Лизинг', 'Лизинг');
  static CRAUD_CREDIT = new ContractTypeEnum(21, 'Крауд Кредит', 'КраудКредит');
}

class BiddingLawEnum extends AbstractEnum {
  static FZ_44 = new BiddingLawEnum('44-ФЗ', '44-ФЗ');
  static FZ_223 = new BiddingLawEnum('223-ФЗ', '223-ФЗ');
  static FZ_185 = new BiddingLawEnum('185-ФЗ', '185-ФЗ');
}

/**
 * Типы пакетов документов заявки
 */
class BidPackageTypeEnum extends AbstractEnum {
  static QUESTIONNAIRE = new BidPackageTypeEnum('QUESTIONNAIRE', 'Анкета');
  static OFFER = new BidPackageTypeEnum('OFFER', 'Предложение');
  static ISSUE = new BidPackageTypeEnum('ISSUE', 'Выпуск');
}

class HashTypeEnum extends AbstractEnum {
  static HASH_ECP = new HashTypeEnum(0, 'Хеш для открепленной подписи');
  static HASH_BASE_64 = new HashTypeEnum(1, 'Хеш для прикрепленной подписи');
}

class BidTags extends AbstractEnum {
  static INSURANCE_REQUIRED = new BidTags('INSURANCE_REQUIRED', 'Требуется страховка');
  static RETURNED_TO_REWORK = new BidTags('RETURNED_TO_REWORK', 'Была в доработке');
  static DECLINED_OVER_10_MILLION = new BidTags('DECLINED_OVER_10_MILLION', 'Отказ при сумме заявки >= 10 млн.');
  static APPROVED = new BidTags('APPROVED', 'Одобренная');
  static MULTI_BANK = new BidTags('MULTI_BANK', 'Групповая мульти-банк заявка');
  static MSP = new BidTags('MSP', 'Заявка от МСП');
}

class BankAdvantageEnum extends AbstractEnum {
  static DEPOSIT = new BankAdvantageEnum('DEPOSIT', 'Залог');
  static NO_DEPOSIT = new BankAdvantageEnum('NO_DEPOSIT', 'Без залога');
  static DEPOSIT_STATE = new BankAdvantageEnum('DEPOSIT_STATE', 'Под залог недвижимости');
  static GUARANTOR = new BankAdvantageEnum('GUARANTOR', 'Поручительство');
  static GOS = new BankAdvantageEnum('GOS', 'С гос поддержкой');
}

class BidProcessingStatusEnum extends AbstractEnum {
  static NULL = new BidProcessingStatusEnum(null, 'Нет данных');
  static FILLING = new BidProcessingStatusEnum('FILLING', 'Заполнение');
  static DATA_LOADING = new BidProcessingStatusEnum('DATA_LOADING', 'Загрузка данных');
  static WAITING_FOR_BANK = new BidProcessingStatusEnum('WAITING_FOR_BANK', 'Ожидание ответа от банка');
  static REFILLING = new BidProcessingStatusEnum('REFILLING', 'Дозаполнить');
  static READY_FOR_SIGN = new BidProcessingStatusEnum('READY_FOR_SIGN', 'Готово к подписанию');
  static SENT_TO_BANK = new BidProcessingStatusEnum('SENT_TO_BANK', 'Направлена в банк');
  static REJECTED = new BidProcessingStatusEnum('REJECTED', 'Отказ');
}

class TaskStatus extends AbstractEnum {
  static NEW = new TaskStatus('NEW', 'Новая');
  static EXECUTING = new TaskStatus('EXECUTING', 'В работе', 'В работу');
  static PAUSED = new TaskStatus('PAUSED', 'Пауза', 'На паузу');
  static RETURNED = new TaskStatus('RETURNED', 'Возврат', 'Вернуть');
  static FINISHED = new TaskStatus('FINISHED', 'Выполнена', 'Выполнить');
}

class TaskLogEventType extends AbstractEnum {
  static STATUS_CHANGE = new TaskStatus('STATUS_CHANGE', 'Изменение статуса');
  static RESPONSIBLE_CHANGE = new TaskStatus('RESPONSIBLE_CHANGE', 'Изменение исполнителя');
  static ESTIMATE_CHANGE = new TaskStatus('ESTIMATE_CHANGE', 'Изменение оценки сроков');
}

export {
  MonthsEnum,
  PeriodsEnum,
  IssuedPortal,
  DocumentTypeEnum,
  BidStatusEnum,
  BidTypeEnum,
  GenderEnum,
  BasisOfAuthorityEnum,
  TariffTypeEnum,
  DeliveryTypeEnum,
  DeliveryStatusEnum,
  AccountingTypeEnum,
  PledgeTypeEnum,
  TaxationSystemEnum,
  AnketaSourceEnum,
  AnketaDisplayTypeEnum,
  SectionsStateEnum,
  PostScoringStateEnum,
  PostScoringActionEnum,
  SupremeGoverningBodyEnum,
  UrgencyLevelEnum,
  DiscountRequestStatusEnum,
  MaritalStatusEnum,
  SellingTaskStatusEnum,
  UserTypeEnum,
  ContractTypeEnum,
  BiddingLawEnum,
  BidPackageTypeEnum,
  HashTypeEnum,
  BidTags,
  BankAdvantageEnum,
  BidProcessingStatusEnum,
  OversupplyReasonEnum,
  TaskStatus,
  TaskLogEventType,
};
