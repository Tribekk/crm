import Server from '@app/util/Server';

Server.Init();

export default class ApiWidgets {

  /**
   * Статистика по статусам и воронкам
   *
   * @returns {Promise<*>}
   * @param filter
   */
  static async getBoardsStatistics(filter) {
    return await Server.getSerializer('v1/widget/boards-statistics', filter).then(response => {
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
    return await Server.getSerializer('v1/widget/active-clients-statistics/statuses', filter).then(response => {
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
    return await Server.getSerializer('v1/widget/active-clients-statistics/sources', filter).then(response => {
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
    return await Server.getSerializer('v1/widget/active-clients-statistics/created/managers', filter).then(response => {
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
    return await Server.getSerializer('v1/widget/active-clients-statistics/paid/managers', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Статистика: кол-во задач в работе у аналитиков
   *
   * @returns {Promise<*>}
   */
  static async getExecutingTaskAnalyticsStatistics() {
    return await Server.getSerializer('v1/widget/executing-tasks/analytics').then(response => {
      return Promise.resolve(response.data.data ?? []);
    })
  }

  /**
   * Статистика: кол-во задач в работе по типам
   *
   * @returns {Promise<*>}
   */
  static async getExecutingTaskTypesStatistics() {
    return await Server.getSerializer('v1/widget/executing-tasks/types').then(response => {
      return Promise.resolve(response.data.data ?? []);
    })
  }

  /**
   * Виджет: Нагрузка аналитиков
   *
   * @returns {Promise<*>}
   */
  static async getAnalystWorkload(filter) {
    return await Server.getSerializer('v1/widget/analyst-workload', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Виджет: Выполнено сегодня
   *
   * @returns {Promise<*>}
   */
  static async getCompletedToday(filter) {
    return await Server.getSerializer('v1/widget/completed-today', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Виджет: Задачи с ошибками
   *
   * @returns {Promise<*>}
   */
  static async getTasksWithErrors(filter) {
    return await Server.getSerializer('v1/widget/tasks-with-errors', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Виджет: Задачи план/факт
   *
   * @returns {Promise<*>}
   */
  static async getTasksPlanFact(filter) {
    return await Server.getSerializer('v1/widget/tasks-plan-fact', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Виджет: Выработка
   *
   * @returns {Promise<*>}
   */
  static async getProduction(filter) {
    return await Server.getSerializer('v1/widget/production', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Виджет: Закрытые за 24 часа
   *
   * @returns {Promise<*>}
   */
  static async getTasks24(filter) {
    return await Server.getSerializer('v1/widget/tasks-24', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
