import Server from '@app/util/Server';

Server.Init();

export default class TaskService {
  static async getTypes() {
    return await Server.get('task-types').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createTask(data) {
    return await Server.post('task', data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async changeResponsible(taskId, data) {
    return await Server.patch(`task/${taskId}/responsible`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async changeEstimate(taskId, data) {
    return await Server.patch(`task/${taskId}/estimate`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async changeType(taskId, data) {
    return await Server.patch(`task/${taskId}/type`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTask(id) {
    return await Server.get(`task/${id}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTaskTarget(id) {
    return await Server.get(`task/${id}/target`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTaskHistory(id) {
    return await Server.get(`task/${id}/history`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async addComment(id, message) {
    return await Server.post(`task/${id}/comment`, {message}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getAssignableUsers() {
    return await Server.get(`tasks/assignable-users`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async startTask(taskId, data) {
    return await Server.post(`/task/${taskId}/start`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async pauseTask(taskId, data) {
    return await Server.post(`/task/${taskId}/pause`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async returnTask(taskId, data) {
    return await Server.post(`/task/${taskId}/return`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async finishTask(taskId, data) {
    return await Server.post(`/task/${taskId}/finish`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTasks(filter, page, limit, sort) {
    return await Server.getSerializer('/tasks', {filter, page, limit, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTasksAsResponsible(filter, page, limit, sort) {
    return await Server.getSerializer('/tasks/my/as-responsible', {filter, page, limit, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTasksAsAuthor(filter, page, limit, sort) {
    return await Server.getSerializer('/tasks/my/as-author', {filter, page, limit, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getNonViewedTasks() {
    return await Server.get('/tasks/non-viewed').then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
