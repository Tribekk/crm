import Server from '@app/util/Server';

Server.Init();

export default class ApiDepartmentService {
  static async getDepartments() {
    return await Server.get('/departments').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createDepartment({title}) {
    return await Server.post('/department', {title}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async updateDepartment(id, data) {
    return await Server.patch(`/department/${id}`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async deleteDepartment(id) {
    return await Server.delete(`/department/${id}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async setDepartmentLeader(id, userId) {
    return await Server.patch(`/department/${id}`, {
      leaderId: userId
    }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
