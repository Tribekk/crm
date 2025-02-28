import Server from '@app/util/Server';

Server.Init();

export default class ApiUserService {

  static async getList(data) {
    return await Server.getSerializer('/users', data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async getAssignableUsers() {
    return await Server.get('users/employees').then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getManagerUsers() {
    return await Server.get('users/managers').then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getLeaderUsers() {
    return await Server.get('users/leaders').then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getAnalyticUsers() {
    return await Server.get('users/analytics').then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getCuratorUsers() {
    return await Server.get('users/curators').then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getAgentUsers() {
    return await Server.get('users/agents').then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getUsersByDepartment(departmentId) {
    return await Server.get(`/users/department/${departmentId}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async getCuratorsByDepartment(departmentId) {
    return await Server.get(`/users/department/${departmentId}?curator=true`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async getGroupByDepartment(data) {
    return await Server.get('/users/get-group-by-department').then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    })
  }

  static async getUser(id) {
    return await Server.get('/users/' + id).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async getUserProductionRates(id) {
    return await Server.get(`/users/${id}/production-rates`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async addYearUserProductionRate(id, year) {
    return await Server.post(`/users/${id}/production-rates`, {year}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async updateProductionRate(id, data) {
    return await Server.patch(`/users/${id}/production-rates`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async delete(id) {
    return await Server.delete('/users/' + id).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async getUserToken(id) {
    return await Server.get(`/users/${id}/auth/token`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async create(data) {
    return await Server.post(`/users/create`, data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async update(id, data) {
    return await Server.post(`/users/${id}`, data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async updateEntity(id, data) {
    return await Server.post(`/users/${id}/entity`, data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async toggleBlocked(id) {
    return await Server.post('/users/' + id + '/blocked').then((response) => {
      return response.status === 200;
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async getUserAccess(id) {
    return await Server.get('/users/' + id + '/access').then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async updatePermissionUser(id, permissions) {
    return await Server.post('/users/' + id + '/access/save', permissions).then((response) => {
      return response.status === 200;
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async getUserApiAccess(id) {
    return await Server.get(`/users/${id}/api-access`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async createUserApiAccess(id) {
    return await Server.post(`/users/${id}/api-access`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async deleteUserApiAccess(id) {
    return await Server.delete(`/users/${id}/api-access`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async toggleWidget(id, widget) {
    return await Server.post(`/users/${id}/widget/toggle`, { widget }).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

}
