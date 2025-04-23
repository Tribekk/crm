import Server from '@app/util/Server';

Server.Init();

export default class ApiAnalytics {
  /**
   * Аналитика "Созданные заявки"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getCreatedBids(filter) {
    return await Server.getSerializer('v1/analytics/created-bids', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Созданные заявки"
   * @returns {Promise<*>}
   * @param filter
   */
  static getCreatedBidsReport(filter) {
    return Server.downloadUrl('api/v1/analytics/created-bids/report', {filter})
  }

  /**
   * Аналитика "Выданные гарантии"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getIssuedBg(filter) {
    return await Server.getSerializer('v1/analytics/issued-bg', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Выданные гарантии"
   * @returns {Promise<*>}
   * @param filter
   */
  static getIssuedBgReport(filter) {
    return Server.downloadUrl('api/v1/analytics/issued-bg/report', {filter})
  }

  /**
   * Аналитика "Рекламный трафик"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getAdvertisingTraffic(filter) {
    return await Server.getSerializer('v1/analytics/advertising-traffic', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Рекламный трафик"
   * @returns {Promise<*>}
   * @param filter
   */
  static getAdvertisingTrafficReport(filter) {
    return Server.downloadUrl('api/v1/analytics/advertising-traffic/report', {filter})
  }

  /**
   * Аналитика "P&L"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getPL(filter, sort) {
    return await Server.getSerializer('v1/analytics/pl', {filter, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "P&L"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getPLReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/pl/report', {filter, sort})
  }

  /**
   * Аналитика "Еженедельный отчет по выручке"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getRevenue(filter, sort) {
    return await Server.getSerializer('v1/analytics/revenue', {filter, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Еженедельный отчет по выручке"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getRevenueReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/revenue/report', {filter, sort})
  }

  /**
   * Аналитика "Сводный отчет по банкам"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getConsolidatedBanks(filter, sort) {
    return await Server.getSerializer('v1/analytics/consolidated-banks', {filter, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Сводный отчет по банкам"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getConsolidatedBanksReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/consolidated-banks/report', {filter, sort})
  }

  /**
   * Аналитика "Год работы"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getInternshipEffectiveness(filter, sort) {
    return await Server.getSerializer('v1/analytics/internship-effectiveness', {filter, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Год работы"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getInternshipEffectivenessReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/internship-effectiveness/report', {filter, sort})
  }

  /**
   * Отчет "Зарплата МОП"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getSalary(filter, sort) {
    return await Server.getSerializer('v1/analytics/salary', {filter, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Зарплата МОП"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getSalaryReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/salary/report', {filter, sort})
  }

  /**
   * Аналитика "Мониторинг времени выполнения задач"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getMonitoringTaskExecutionTime(filter) {
    return await Server.getSerializer('v1/analytics/monitoring-task-execution-time', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Мониторинг времени выполнения задач"
   * @returns {Promise<*>}
   * @param filter
   */
  static getMonitoringTaskExecutionTimeReport(filter) {
    return Server.downloadUrl('api/v1/analytics/monitoring-task-execution-time/report', {filter})
  }

  /**
   * Аналитика "Задачи, закрытые за 24ч"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getMonitoringClosedTask(filter) {
    return await Server.getSerializer('v1/analytics/monitoring-closed-task', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Задачи, закрытые за 24ч"
   * @returns {Promise<*>}
   * @param filter
   */
  static getMonitoringClosedTaskReport(filter) {
    return Server.downloadUrl('api/v1/analytics/monitoring-closed-task/report', {filter})
  }

  /**
   * Аналитика "План/факт"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getPlanFact(filter) {
    return await Server.getSerializer('v1/analytics/plan-fact', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "План/факт"
   * @returns {Promise<*>}
   * @param filter
   */
  static getPlanFactReport(filter) {
    return Server.downloadUrl('api/v1/analytics/plan-fact/report', {filter})
  }

  /**
   * Аналитика "Выработка нормы часов за месяц"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getProductionStandardHours(filter) {
    return await Server.getSerializer('v1/analytics/production-standard-hours', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Выработка нормы часов за месяц"
   * @returns {Promise<*>}
   * @param filter
   */
  static getProductionStandardHoursReport(filter) {
    return Server.downloadUrl('api/v1/analytics/production-standard-hours/report', {filter})
  }

  /**
   * Аналитика "Отчёт по ошибкам"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getErrorReport(filter) {
    return await Server.getSerializer('v1/analytics/error-report', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Отчёт по ошибкам"
   * @returns {Promise<*>}
   * @param filter
   */
  static getErrorReportReport(filter) {
    return Server.downloadUrl('api/v1/analytics/error-report/report', {filter})
  }

  /**
   * Аналитика "Эффективность задач, поставленных ОП в ОА"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getTaskEfficiency(filter) {
    return await Server.getSerializer('v1/analytics/task-efficiency', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Эффективность задач, поставленных ОП в ОА"
   * @returns {Promise<*>}
   * @param filter
   */
  static getTaskEfficiencyReport(filter) {
    return Server.downloadUrl('api/v1/analytics/task-efficiency/report', {filter})
  }
}
