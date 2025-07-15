import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentService {
  static async get() {
    return await Server.get('/agents').then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
  static async entities() {
    return await Server.get('/agents/entities').then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
  static async getByCriteria(filter, sort, page, limit) {
    return await Server.getSerializer('/agents', {filter, sort, page, limit}).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async find(agentId) {
    return await Server.get(`/agents/${agentId}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async update(agentId, data) {
    return await Server.patch(`/agents/${agentId}`, data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async create(data) {
    return await Server.post('/agents', data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async delete(agentId) {
    return await Server.delete(`/agents/${agentId}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async getDeals(agentId) {
    return await Server.get(`/agents/${agentId}/deals`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async getDealStatistics(agentId) {
    return await Server.get(`/agents/${agentId}/deal-statistics`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
}
