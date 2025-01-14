import Server from '@app/util/Server';

Server.Init();

export default class ApiPermissionService {

  static async getRoleList(data = {}) {
    return await Server.getSerializer('/roles', data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async getRole(id) {
    return await Server.get('/roles/' + id).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async createRole(data) {
    return await Server.post('/roles/', data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async updateRole(id, data) {
    return await Server.put('/roles/' + id, data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async deleteRole(id) {
    return await Server.delete('/roles/' + id).then((response) => {
      return response.data;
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
