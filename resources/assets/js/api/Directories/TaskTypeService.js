import Server from '@app/util/Server';

Server.Init();

export default class ApiTaskTypeService {
  static async getTaskTypes() {
    return await Server.get('/task-types').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createTaskType({title}) {
    return await Server.post('/task-type', {title}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async updateTaskType(id, data) {
    return await Server.patch(`/task-type/${id}`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async deleteTaskType(id) {
    return await Server.delete(`/task-type/${id}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
