import Server from '@app/util/Server';

Server.Init();

export default class ApiSubAgentService {
  static async getSubAgent(id) {
    return await Server.get('/auth/agent/employees/' + id)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async subAgentList(data) {
    return await Server.get('/auth/agent/employees', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async subAgentAll() {
    return await Server.get('/auth/agent/employees/list')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async changeEmployeeBid(bidId, employeeId) {
    return await Server.post('bids/' + bidId + '/employee/' + employeeId + '/change')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async createSubUser(data) {
    return await Server.post('/auth/agent/employees', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async updateSubUser(id, data) {
    return await Server.post('/auth/agent/employees/' + id, data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async toggleSubUserBlocked(id) {
    return await Server.post('/auth/agent/employees/' + id + '/blocked')
      .then((response) => {
        return response.status === 200;
      })
      .catch(() => {
        return false;
      })
  }

  static async enabledRates(id) {
    return await Server.post('/auth/agent/employees/' + id + '/rates-enabled')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
  static async getAgentRate(id) {
    return await Server.get('/auth/agent/employees/' + id + '/rates')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async setAgentRate(id, data) {
    return await Server.post('/auth/agent/employees/' + id + '/rates', data)
      .then(response => {
        return response.status === 200;
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async deleteAgentRatesForBank(id, data) {
    return await Server.delete(`/auth/agent/employees/${ id }/rates`, {data: data})
      .then(response => {
        return response.status === 200;
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

}
