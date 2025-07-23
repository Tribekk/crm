import Server from '@app/util/Server';

Server.Init();

export default class ApiAnalytics {
  /**
   * Аналитика "Созданные заявки"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getCreatedBids(filter) {
    return await Server.getSerializer('v1/analytics/created-bids', { filter }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Созданные заявки"
   * @returns {Promise<*>}
   * @param filter
   */
  static getCreatedBidsReport(filter) {
    return Server.downloadUrl('api/v1/analytics/created-bids/report', { filter })
  }

  /**
   * Аналитика "Выданные гарантии"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getIssuedBg(filter) {
    return await Server.getSerializer('v1/analytics/issued-bg', { filter }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Выданные гарантии"
   * @returns {Promise<*>}
   * @param filter
   */
  static getIssuedBgReport(filter) {
    return Server.downloadUrl('api/v1/analytics/issued-bg/report', { filter })
  }

  /**
   * Аналитика "Рекламный трафик"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getAdvertisingTraffic(filter) {
    return await Server.getSerializer('v1/analytics/advertising-traffic', { filter }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Рекламный трафик"
   * @returns {Promise<*>}
   * @param filter
   */
  static getAdvertisingTrafficReport(filter) {
    return Server.downloadUrl('api/v1/analytics/advertising-traffic/report', { filter })
  }

  /**
   * Аналитика "Конверсия площадок"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getConversionOfSource(filter) {
    return await Server.getSerializer('v1/analytics/conversion-of-source', { filter }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Конверсия площадок"
   * @returns {Promise<*>}
   * @param filter
   */
  static getConversionOfSourceReport(filter) {
    return Server.downloadUrl('api/v1/analytics/conversion-of-source/report', { filter })
  }

  /**
   * Аналитика "P&L"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getPL(filter, sort) {
    return await Server.getSerializer('v1/analytics/pl', { filter, sort }).then(response => {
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
    return Server.downloadUrl('api/v1/analytics/pl/report', { filter, sort })
  }

  /**
   * Аналитика "Еженедельный отчет по выручке"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getRevenue(filter, sort) {
    return await Server.getSerializer('v1/analytics/revenue', { filter, sort }).then(response => {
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
    return Server.downloadUrl('api/v1/analytics/revenue/report', { filter, sort })
  }

  /**
   * Аналитика "Сводный отчет по банкам"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getConsolidatedBanks(filter, sort) {
    return await Server.getSerializer('v1/analytics/consolidated-banks', { filter, sort }).then(response => {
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
    return Server.downloadUrl('api/v1/analytics/consolidated-banks/report', { filter, sort })
  }

  /**
   * Аналитика "Доход агентов"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getAgentsIncome(filter, sort) {
    return await Server.getSerializer('v1/analytics/agents-income', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Доход агентов"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getAgentsIncomeReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/agents-income/report', { filter, sort })
  }

  /**
   * Аналитика "Год работы"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getInternshipEffectiveness(filter, sort) {
    return await Server.getSerializer('v1/analytics/internship-effectiveness', { filter, sort }).then(response => {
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
    return Server.downloadUrl('api/v1/analytics/internship-effectiveness/report', { filter, sort })
  }

  /**
   * Отчет "Зарплата МОП"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getSalary(filter, sort) {
    return await Server.getSerializer('v1/analytics/salary', { filter, sort }).then(response => {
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
    return Server.downloadUrl('api/v1/analytics/salary/report', { filter, sort })
  }

  /**
   * Отчет "Доход по отделам: план/факт"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getDepartmentIncome(filter, sort) {
    return await Server.getSerializer('v1/analytics/department-income', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Доход по отделам: план/факт"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getDepartmentIncomeReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/department-income/report', { filter, sort })
  }

  /**
   * Аналитика "Мониторинг времени выполнения задач"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getMonitoringTaskExecutionTime(filter, sort) {
    return await Server.getSerializer('v1/analytics/monitoring-task-execution-time', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Мониторинг времени выполнения задач"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getMonitoringTaskExecutionTimeReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/monitoring-task-execution-time/report', { filter, sort })
  }

  /**
   * Аналитика "Задачи, закрытые за 24ч"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getMonitoringClosedTask(filter, sort) {
    return await Server.getSerializer('v1/analytics/monitoring-closed-task', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Задачи, закрытые за 24ч"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getMonitoringClosedTaskReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/monitoring-closed-task/report', { filter, sort })
  }

  /**
   * Аналитика "План/факт"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getPlanFact(filter, sort) {
    return await Server.getSerializer('v1/analytics/plan-fact', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "План/факт"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getPlanFactReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/plan-fact/report', { filter, sort })
  }

  /**
   * Аналитика "Выработка нормы часов за месяц"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getProductionStandardHours(filter, sort) {
    return await Server.getSerializer('v1/analytics/production-standard-hours', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Выработка нормы часов за месяц"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getProductionStandardHoursReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/production-standard-hours/report', { filter, sort })
  }

  /**
   * Аналитика "Отчёт по ошибкам"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getErrorReport(filter, sort) {
    return await Server.getSerializer('v1/analytics/error-report', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Отчёт по ошибкам"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getErrorReportReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/error-report/report', { filter, sort })
  }

  /**
   * Аналитика "Эффективность задач, поставленных ОП в ОА"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getTaskEfficiency(filter, sort) {
    return await Server.getSerializer('v1/analytics/task-efficiency', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Эффективность задач, поставленных ОП в ОА"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getTaskEfficiencyReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/task-efficiency/report', { filter, sort })
  }

  /**
   * Аналитика "Компании в аналитике"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getCompaniesAnalytics(filter, sort) {
    return await Server.getSerializer('v1/analytics/companies-analytics', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Компании в аналитике"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getCompaniesAnalyticsReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/companies-analytics/report', { filter, sort })
  }

  /**
   * Аналитика "Сводка"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static async getTaskSummary(filter, sort) {
    return await Server.getSerializer('v1/analytics/task-summary', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Excel "Сводка"
   * @returns {Promise<*>}
   * @param filter
   * @param sort
   */
  static getTaskSummaryReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/task-summary/report', { filter, sort })
  }

  /**
     * Аналитика "Сводка БО"
     * @returns {Promise<*>}
     * @param filter
     * @param sort
     */
  static async getBoSummary(filter, sort) {
    return await Server.getSerializer('v1/analytics/bo-summary', { filter, sort }).then(response => {
      return Promise.resolve(response.data.data);
    });
  }

  /**
   * Excel "Сводка БО"
   * @returns {string}
   * @param filter
   * @param sort
   */
  static getBoSummaryReport(filter, sort) {
    return Server.downloadUrl('api/v1/analytics/bo-summary/report', { filter, sort });
  }

}
