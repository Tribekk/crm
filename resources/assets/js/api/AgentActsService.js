import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentActsService {
  static async getActs(data) {
    return await Server.post('/auth/agent/acts', data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    });
  }
  static async generate(actId) {
    return await Server.get(`/auth/agent/acts/${actId}/generate`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    });
  }
}
