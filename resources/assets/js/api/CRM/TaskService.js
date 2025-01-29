import Server from '@app/util/Server';

Server.Init();

export default class ApiTaskService {
  static async getTaskStatuses() {
    return await Server.get('/task-statuses').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTasks(filter, page, limit) {
    return await Server.getSerializer('/tasks', {
      filter, page, limit
    }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getMyTasks() {
    return await Server.get('/tasks/my').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createTask(data) {
    return await Server.post('/task', data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async showTask(taskId) {
    return await Server.get(`/task/${taskId}`).then(response => {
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
}
