import Server from '@app/util/Server';

Server.Init();

export default class ApiPermissionService {
  static async getRole(id) {
    return await Server.get('/roles/' + id).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async update(id, data) {
    return await Server.post('/roles/' + id, data).then((response) => {
      return response.data;
    }).catch(() => {
      return false;
    })
  }

  static async getRoleList(data = {}) {
    return await Server.getSerializer('/access/roles', data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async getPermissionList() {
    return await Server.get('/access/permissions').then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }
}
