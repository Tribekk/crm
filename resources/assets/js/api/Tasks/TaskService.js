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

  static async delete(taskId) {
    return await Server.delete(`task/${taskId}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async changeMessage(taskId, data) {
    return await Server.patch(`task/${taskId}/message`, data).then(response => {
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

  static async changeHasError(taskId, data) {
    return await Server.patch(`task/${taskId}/has-error`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async changeIsUrgency(taskId, data) {
    return await Server.patch(`task/${taskId}/is-urgency`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTask(id) {
    return await Server.get(`task/${id}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async recalculateTimes(id) {
    return await Server.get(`task/${id}/recalculate`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTaskHistory(id) {
    return await Server.get(`task/${id}/history`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async addComment(id, message, files) {
    const formData = new FormData();
    formData.append('message', message);
    for (const file of files) {
      formData.append('attachments[]', file);
    }
    return await Server.post(`task/${id}/comment`, formData).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async readyTask(taskId, data) {
    return await Server.post(`/task/${taskId}/ready`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async startTask(taskId, data) {
    return await Server.post(`/task/${taskId}/start`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async pauseTask(taskId, data) {
    return await Server.post(`/task/${taskId}/pause`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async lunchTask(taskId, data) {
    return await Server.post(`/task/${taskId}/lunch`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async finishTask(taskId, data) {
    return await Server.post(`/task/${taskId}/finish`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async returnTask(taskId, data) {
    return await Server.post(`/task/${taskId}/return`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async checkTask(taskId, data) {
    return await Server.post(`/task/${taskId}/check`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async verifiedTask(taskId, data) {
    return await Server.post(`/task/${taskId}/verified`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async notRelevantTask(taskId, data) {
    return await Server.post(`/task/${taskId}/not-relevant`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async getTasks(filter, page, limit, sort) {
    return await Server.getSerializer('/tasks', {filter, page, limit, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTasksGroupByStatuses(filter) {
    return await Server.getSerializer(`/tasks/grouped`, {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTasksStatsGroupByStatuses(filter) {
    return await Server.getSerializer(`/tasks/grouped/stats`, {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getCheckTaskCount() {
    return await Server.get('/tasks/check-count').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTasksByStatus(status, cursor, filter) {
    return await Server.getSerializer(`/tasks/grouped?status=${status}&cursor=${cursor}`, {filter}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getNonViewedTasks() {
    return await Server.get('/tasks/non-viewed').then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
