import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentActsService {

  static async getList(data) {
    return await Server.post('/acts', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(error => {
        return Promise.reject(error);
      });
  }

  static async getStatistic(data) {
    return await Server.post('/acts/statistic', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      });
  }

  static async refreshAct(actId) {
    return await Server.post(`/acts/${actId}/refresh-act`)
      .then((response) => {
        return Promise.resolve(response.data.data);
      });
  }

  static async togglePaidStatus(actId, data) {
    return await Server.post(`/acts/paid-status/${actId}`, data);
  }

}
