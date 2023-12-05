import Server from '@app/util/Server';

Server.Init();

export default class ApiCuratorService {

  static async changeCuratorByAgent(agentId, curatorId) {
    return await Server.post(`/agents/${ agentId }/manager/${ curatorId }`)
      .then(response => {
        return response.status === 200;
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }


  /**
   * Получить всех агентов куратора
   * @param curatorId
   * @returns {Promise<unknown>}
   */
  static async getAgentsByCurator(curatorId) {
    return await Server.get('/managers/' + curatorId + '/agents')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Получить всех кураторов
   * @returns {Promise<unknown>}
   */
  static async getAll() {
    return await Server.get('/managers')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }


}
