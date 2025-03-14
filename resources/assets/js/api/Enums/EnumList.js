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

class WeekEnum extends AbstractEnum {
  static MONDAY = new WeekEnum(1, 'Понедельник');
  static TUESDAY = new WeekEnum(2, 'Вторник');
  static WEDNESDAY = new WeekEnum(3, 'Среда');
  static THURSDAY = new WeekEnum(4, 'Четверг');
  static FRIDAY = new WeekEnum(5, 'Пятница');
  static SATURDAY = new WeekEnum(6, 'Суббота');
  static SUNDAY = new WeekEnum(7, 'Воскресенье');
  getShort() {
    switch (this.id) {
      case 1:
        return 'Пн';
      case 2:
        return 'Вт';
      case 3:
        return 'Ср';
      case 4:
        return 'Чт';
      case 5:
        return 'Пт';
      case 6:
        return 'Сб';
      case 7:
        return 'Вс';
    }
  }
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
          from: moment(new Date()).format('YYYY-MM-DD'),
          to: moment(new Date()).add(1, 'd').format('YYYY-MM-DD'),
        };
      case 'YESTERDAY':
        return {
          from: moment(new Date()).add(-1, 'd').format('YYYY-MM-DD'),
          to: moment(new Date()).format('YYYY-MM-DD'),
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

class CrmDealCustomerTypeEnum extends AbstractEnum {
  static CLIENT = new CrmDealCustomerTypeEnum('CLIENT', 'Клиент');
  static AGENT = new CrmDealCustomerTypeEnum('AGENT', 'Агент');
  static ENTITY = new CrmDealCustomerTypeEnum('ENTITY', 'Другое');
}

class IssuedPortal extends AbstractEnum {
  static YOFIN = new IssuedPortal('yofin', 'YoFin');
}

class GenderEnum extends AbstractEnum {
  static MALE = new GenderEnum('MALE', 'Мужской');
  static FEMALE = new GenderEnum('FEMALE', 'Женский');
}

class UserTypeEnum extends AbstractEnum {
  static TYPE_ENTITY = new UserTypeEnum(UserTypes.TYPE_ENTITY.key, UserTypes.TYPE_ENTITY.title);
  static TYPE_EMPLOYEE = new UserTypeEnum(UserTypes.TYPE_EMPLOYEE.key, UserTypes.TYPE_EMPLOYEE.title);
}

class TaskStatus extends AbstractEnum {
  static NEW = new TaskStatus('NEW', 'Новая');
  static READY = new TaskStatus('READY', 'Готова к работе');
  static EXECUTING = new TaskStatus('EXECUTING', 'В работе', 'В работу');
  static PAUSED = new TaskStatus('PAUSED', 'Пауза', 'На паузу');
  static LUNCH = new TaskStatus('LUNCH', 'Обед', 'Обед');
  static RETURNED = new TaskStatus('RETURNED', 'Возврат', 'Вернуть');
  static CHECK = new TaskStatus('CHECK', 'На проверке');
  static VERIFIED = new TaskStatus('VERIFIED', 'Проверена');
  static FINISHED = new TaskStatus('FINISHED', 'Выполнена', 'Выполнить');
  static NOT_RELEVANT = new TaskStatus('NOT_RELEVANT', 'Не актуально');
}

class TaskLogEventType extends AbstractEnum {
  static IMPORT = new TaskStatus('IMPORT', 'Импорт задачи');
  static STATUS_CHANGE = new TaskStatus('STATUS_CHANGE', 'Изменение статуса');
  static RESPONSIBLE_CHANGE = new TaskStatus('RESPONSIBLE_CHANGE', 'Изменение исполнителя');
  static ESTIMATE_CHANGE = new TaskStatus('ESTIMATE_CHANGE', 'Изменение оценки сроков');
}

class WidgetEnum extends AbstractEnum {
  static DASHBOARD_STATUSES = new WidgetEnum('dashboardStatuses', 'Статусы сделок по воронкам');
  static STATISTICS_ACTIVE_STATUSES = new WidgetEnum('statisticsActiveStatuses', 'Текущее кол-во сделок в активных статусах (клиенты в активной работе)');
  static STATISTICS_ACTIVE_SOURCES = new WidgetEnum('statisticsActiveSources', 'Источники сделок (клиенты в активной работе)');
  static STATISTICS_ACTIVE_CREATED_MANAGERS = new WidgetEnum('statisticsActiveCreatedManagers', 'Сделки по менеджерам (клиенты в активной работе)');
  static STATISTICS_ACTIVE_PAID_MANAGERS = new WidgetEnum('statisticsActivePaidManagers', 'Продажи по менеджерам (клиенты в активной работе)');
  static STATISTICS_TASK_ANALYTICS = new WidgetEnum('statisticsTaskAnalytics', 'Задачи аналитиков');
  static STATISTICS_TASK_TYPES = new WidgetEnum('statisticsTaskTypes', 'Задачи аналитиков (типы)');
  static ANALYST_WORKLOAD = new WidgetEnum('analystWorkload', 'Нагрузка аналитиков');
  static COMPLETED_TODAY = new WidgetEnum('completedToday', 'Выполнено за сегодняшний день');
}

class ProductionCalendarType extends AbstractEnum {
  static FREE = new ProductionCalendarType('FREE', 'Выходной день');
  static SHORT = new ProductionCalendarType('SHORT', 'Предпраздничный день');
  static WORKING = new ProductionCalendarType('WORKING', 'Рабочий день');
}

class TimeSheetType extends AbstractEnum {
  static WORKING = new TimeSheetType('WORKING', 'Явка', 'Я');
  static DAYOFF = new TimeSheetType('DAYOFF', 'Выходной', 'В');
  static VACATION = new TimeSheetType('VACATION', 'Отпуск', 'ОТ');
  static WORKING_OFF = new TimeSheetType('WORKING_OFF', 'Явка в выходной день', 'РП');
  static MISSION = new TimeSheetType('MISSION', 'Командировка', 'К');
  static TRAINING = new TimeSheetType('TRAINING', 'Повышение квалификации', 'ПК');
  static EDUCATIONAL = new TimeSheetType('EDUCATIONAL', 'Учебный отпуск', 'У');
  static SICK = new TimeSheetType('SICK', 'Больничный', 'Б');
  static UNPAID_SICK = new TimeSheetType('UNPAID_SICK', 'Неоплачиваемый больничный', 'Т');
}

export {
  MonthsEnum,
  WeekEnum,
  PeriodsEnum,
  CrmDealCustomerTypeEnum,
  IssuedPortal,
  GenderEnum,
  UserTypeEnum,
  TaskStatus,
  TaskLogEventType,
  WidgetEnum,
  ProductionCalendarType,
  TimeSheetType,
};
