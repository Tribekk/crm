import Server from '@app/util/Server';

Server.Init();

export default class ApiTaskService {
  static async createTask(data) {
    return await Server.post('/task', data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
  static async getCheckTaskCount() {
    return await Server.get('/task', data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
