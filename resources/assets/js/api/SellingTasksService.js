import Server from '@app/util/Server';
import qs from "qs";

Server.Init();

export default class ApiSellingTasksService {

  /**
   * Список задач по заявке
   *
   * @param{number} bidId
   */
  static getListByBid(bidId) {
    return Server.get(`/selling-tasks/by-bid/${bidId}/task-list`)
      .then(response => response.data.data);
  }

  /**
   * Список задач по агенту
   *
   * @param {number} agentId
   * @returns {*}
   */
  static getListByAgent(agentId) {
    return Server.get(`/selling-tasks/by-agent/${agentId}/task-list`)
      .then(response => response.data.data);
  }

  /**
   * История заявки
   *
   * @param{number} bidId
   */
  static getBidHistory(bidId) {
    return Server.get(`/selling-tasks/by-bid/${bidId}/bid-history`)
      .then(response => response.data.data);
  }

  /**
   * Список пользователей, из котороых можно выбрать ответсвенного по задаче
   *
   * @returns {*}
   */
  static getResponsibleList() {
    return Server.get(`/selling-tasks/responsible-list`)
      .then(response => response.data.data);
  }

  /**
   * Создание задачи по заявке
   *
   * @param {number} bidId
   * @returns {*}
   */
  static createTaskForBid(bidId, data) {
    return Server.post(`/selling-tasks/by-bid/${bidId}/create`, data)
      .then(response => response.data.data);
  }

  /**
   * Получить данные по заявке
   *
   * @param{number} bidId
   */
  static getBidInfo(bidId) {
    return Server.get(`/selling-tasks/by-bid/${bidId}/bid-info`)
      .then(response => response.data.data);
  }

  static getBidAgentInfo(bidId) {
    return Server.get(`/selling-tasks/by-bid/${bidId}/agent-info`)
      .then(response => response.data.data);
  }

  /**
   * Получить список доступных задач для текущего пользователя
   *
   * @param {object} queryData
   * @returns {*}
   */
  static getTaskList(queryData) {
    const query = `${qs.stringify(queryData)}`;
    return Server.get(`/selling-tasks?${query}`)
      .then(response => response.data.data);
  }

  /**
   * @param {numeric} taskId
   * @param {string} status
   */
  static changeTaskStatus(taskId, status) {
    return Server.post(`/selling-tasks/${taskId}/status`, {status})
      .then(response => response.data.data);
  }

  /**
   * @param {numeric} taskId
   */
  static getTask(taskId) {
    return Server.get(`/selling-tasks/${taskId}`)
      .then(response => response.data.data);
  }

  static getAssignResponsibleList() {
    return Server.get('/selling-tasks/assign-list')
      .then(response => response.data.data);
  }

  static changeAssign(userId, taskId) {
    return Server.post('/selling-tasks/change-assign', {userId, taskId})
      .then(response => response.data.data);
  }

}
