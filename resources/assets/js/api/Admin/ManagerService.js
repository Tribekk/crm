import Server from '@app/util/Server';

Server.Init();

export default class ManagerService {

  static async changeBidManager(bidId, managerId) {
    return await Server.post(`/bids/${bidId}/manager`, {
      manager_id: managerId,
    }).then(response => {
      return response.status === 200;
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
  static async changeBidAgent(bidId, agentId) {
    return await Server.post(`/bids/${bidId}/agent`, {
      agent_id: agentId,
    }).then(response => {
      return response.status === 200;
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async changeCuratorByAgent(agentId, curatorId) {
    return await Server.post(`/agents/${agentId}/manager/${curatorId}`).then(response => {
      return response.status === 200;
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Получить всех кураторов
   * @returns {Promise<unknown>}
   */
  static async getAll() {
    return await Server.get('/managers').then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
}
