import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentActsService {

  static async getActs(data) {
    return await Server.post('/auth/agent/acts', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      });
  }

  static async getActBase64(actId) {
    return await Server.get(`/auth/agent/acts/${actId}/base64`)
      .then(response => {
        return response.data.data.base64;
      })
  }

  static async saveSignature(actId, data) {
    return await Server.post(`/auth/agent/acts/${actId}/signature`, data);
  }
}
