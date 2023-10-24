import Server from '@app/util/Server';

Server.Init();

export default class ApiAdminService {
  static async update(id, data) {
    return await Server.post(`/admin-users/${id}`, data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }
}
