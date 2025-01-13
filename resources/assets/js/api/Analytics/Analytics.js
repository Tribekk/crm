import Server from '@app/util/Server';

Server.Init();

export default class ApiAnalytics {
  /**
   * Аналитика "Созданные заявки"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getCreatedBids(filter) {
    return await Server.getSerializer('v1/analytics/created-bids', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Созданные заявки"
   * @returns {Promise<*>}
   * @param filter
   */
  static getCreatedBidsReport(filter) {
    return Server.downloadUrl('api/v1/analytics/created-bids/report', filter)
  }

  /**
   * Аналитика "Выданные гарантии"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getIssuedBg(filter) {
    return await Server.getSerializer('v1/analytics/issued-bg', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Выданные гарантии"
   * @returns {Promise<*>}
   * @param filter
   */
  static getIssuedBgReport(filter) {
    return Server.downloadUrl('api/v1/analytics/issued-bg/report', filter)
  }

  /**
   * Аналитика "Рекламный трафик"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getAdvertisingTraffic(filter) {
    return await Server.getSerializer('v1/analytics/advertising-traffic', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Рекламный трафик"
   * @returns {Promise<*>}
   * @param filter
   */
  static getAdvertisingTrafficReport(filter) {
    return Server.downloadUrl('api/v1/analytics/advertising-traffic/report', filter)
  }

  /**
   * Аналитика "P&L"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getPL(filter) {
    return await Server.getSerializer('v1/analytics/pl', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "P&L"
   * @returns {Promise<*>}
   * @param filter
   */
  static getPLReport(filter) {
    return Server.downloadUrl('api/v1/analytics/pl/report', filter)
  }

  /**
   * Аналитика "Еженедельный отчет по выручке"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getRevenue(filter) {
    return await Server.getSerializer('v1/analytics/revenue', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Еженедельный отчет по выручке"
   * @returns {Promise<*>}
   * @param filter
   */
  static getRevenueReport(filter) {
    return Server.downloadUrl('api/v1/analytics/revenue/report', filter)
  }

  /**
   * Аналитика "Сводный отчет по банкам"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getConsolidatedBanks(filter) {
    return await Server.getSerializer('v1/analytics/consolidated-banks', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Сводный отчет по банкам"
   * @returns {Promise<*>}
   * @param filter
   */
  static getConsolidatedBanksReport(filter) {
    return Server.downloadUrl('api/v1/analytics/consolidated-banks/report', filter)
  }

  /**
   * Аналитика "Эффективность работников на этапе стажировки"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getInternshipEffectiveness(filter) {
    return await Server.getSerializer('v1/analytics/internship-effectiveness', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Эффективность работников на этапе стажировки"
   * @returns {Promise<*>}
   * @param filter
   */
  static getInternshipEffectivenessReport(filter) {
    return Server.downloadUrl('api/v1/analytics/internship-effectiveness/report', filter)
  }

  /**
   * Аналитика "Мониторинг времени выполнения задач"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getMonitoringTaskExecutionTime(filter) {
    return await Server.getSerializer('v1/analytics/monitoring-task-execution-time', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Мониторинг времени выполнения задач"
   * @returns {Promise<*>}
   * @param filter
   */
  static getMonitoringTaskExecutionTimeReport(filter) {
    return Server.downloadUrl('api/v1/analytics/monitoring-task-execution-time/report', filter)
  }

  /**
   * Аналитика "Контроль закрытых аналитиком задач"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getMonitoringClosedTask(filter) {
    return await Server.getSerializer('v1/analytics/monitoring-closed-task', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Контроль закрытых аналитиком задач"
   * @returns {Promise<*>}
   * @param filter
   */
  static getMonitoringClosedTaskReport(filter) {
    return Server.downloadUrl('api/v1/analytics/monitoring-closed-task/report', filter)
  }

  /**
   * Аналитика "План/факт"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getPlanFact(filter) {
    return await Server.getSerializer('v1/analytics/plan-fact', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "План/факт"
   * @returns {Promise<*>}
   * @param filter
   */
  static getPlanFactReport(filter) {
    return Server.downloadUrl('api/v1/analytics/plan-fact/report', filter)
  }

  /**
   * Аналитика "Выработка нормы часов за месяц"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getProductionStandardHours(filter) {
    return await Server.getSerializer('v1/analytics/production-standard-hours', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Выработка нормы часов за месяц"
   * @returns {Promise<*>}
   * @param filter
   */
  static getProductionStandardHoursReport(filter) {
    return Server.downloadUrl('api/v1/analytics/production-standard-hours/report', filter)
  }

  /**
   * Аналитика "Эффективность задач, поставленных ОП в ОА"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getTaskEfficiency(filter) {
    return await Server.getSerializer('v1/analytics/task-efficiency', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Эффективность задач, поставленных ОП в ОА"
   * @returns {Promise<*>}
   * @param filter
   */
  static getTaskEfficiencyReport(filter) {
    return Server.downloadUrl('api/v1/analytics/task-efficiency/report', filter)
  }

  /**
   * Статистика по статусам и воронкам
   *
   * @returns {Promise<*>}
   * @param filter
   */
  static async getBoardsStatistics(filter) {
    return await Server.getSerializer('v1/desktop/boards-statistics', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Статистика по статусам для воронки
   * "Клиенты в активной работе"
   *
   * @returns {Promise<*>}
   * @param filter
   */
  static async getActiveClientsStatusesStatistics(filter) {
    return await Server.getSerializer('v1/desktop/active-clients-statistics/statuses', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Статистика по источникам для воронки
   * "Клиенты в активной работе"
   *
   * @returns {Promise<*>}
   * @param filter
   */
  static async getActiveClientsSourcesStatistics(filter) {
    return await Server.getSerializer('v1/desktop/active-clients-statistics/sources', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Статистика созданных сделок по менеджерам
   * "Клиенты в активной работе"
   *
   * @returns {Promise<*>}
   * @param filter
   */
  static async getActiveClientsCreatedManagersStatistics(filter) {
    return await Server.getSerializer('v1/desktop/active-clients-statistics/created/managers', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Статистика оплаченных сделок по менеджерам
   * "Клиенты в активной работе"
   *
   * @returns {Promise<*>}
   * @param filter
   */
  static async getActiveClientsPaidManagersStatistics(filter) {
    return await Server.getSerializer('v1/desktop/active-clients-statistics/paid/managers', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Статистика: кол-во задач в работе у аналитиков
   *
   * @returns {Promise<*>}
   */
  static async getExecutingTaskAnalyticsStatistics() {
    return await Server.getSerializer('v1/desktop/executing-tasks/analytics').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Статистика: кол-во задач в работе по типам
   *
   * @returns {Promise<*>}
   */
  static async getExecutingTaskTypesStatistics() {
    return await Server.getSerializer('v1/desktop/executing-tasks/types').then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
