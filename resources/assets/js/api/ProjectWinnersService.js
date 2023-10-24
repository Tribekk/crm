import Server from '@app/util/Server';

Server.Init();

export default class ApiPermissionService {

  static async getUserAccess(userId) {
    return await Server.get(`/access/user/${userId}/all`)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      })
  }

  static async updatePermissionUser(userId, permissions) {
    return await Server.post(`/access/user/${userId}/save`, permissions)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      })
  }

  static async getRole(id) {
    return await Server.get('/roles/'+id)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      })
  }

  static async update(id, data) {
    return await Server.post('/roles/'+id, data)
      .then((response) => {
        return response.data;
      })
      .catch(() => {
        return false;
      })
  }

  static async getRoleListStat() {
    return await Server.get('/roles/stat')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      })
  }

  static async getRoleList() {
    return await Server.get('/access/roles')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      })
  }

  static async getPermissionList() {
    return await Server.get('/access/permissions')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      })
  }

  static async getFeatureList() {
    return await Server.get('/access/feature')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      })
  }
}
