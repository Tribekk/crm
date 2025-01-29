import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentService {
  static async create(data) {
    return await Server.post(`/agents/`, data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async update(id, data) {
    return await Server.post(`/agents/${id}`, data).then((response) => {
      return response.status === 200
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async delete(id) {
    return await Server.delete(`/agents/${id}`).then((response) => {
      return Promise.resolve(response.status === 200);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
}
