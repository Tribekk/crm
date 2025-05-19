import Server from '@app/util/Server';

Server.Init();

export default class ApiPositionService {
  static async getPositions() {
    return await Server.get('/positions').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createPosition(data) {
    return await Server.post('/position', data).then(response => {
      return Promise.resolve(response.data.data);
    });
  }

  static async updatePosition(id, data) {
    return await Server.patch(`/position/${id}`, data).then(response => {
      return Promise.resolve(response.data.data);
    });
  }

  static async deletePosition(id) {
    return await Server.delete(`/position/${id}`).then(response => {
      return Promise.resolve(response.data.data);
    });
  }

}
