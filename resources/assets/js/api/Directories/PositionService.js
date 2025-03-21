import Server from '@app/util/Server';

Server.Init();

export default class ApiPositionService {
  static async getPositions() {
    return await Server.get('/positions').then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
