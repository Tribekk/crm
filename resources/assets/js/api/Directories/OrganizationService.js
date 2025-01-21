import Server from '@app/util/Server';

Server.Init();

export default class ApiOrganizationService {
  static async all() {
    return await Server.get('/organizations').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async create(data) {
    return await Server.post('/organizations', data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async update(id, data) {
    return await Server.patch(`/organizations/${id}`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async delete(id) {
    return await Server.delete(`/organizations/${id}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
