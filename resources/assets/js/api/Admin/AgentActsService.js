import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentActsService {
  static async getActs(data) {
    return await Server.post('/acts', data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  static download(actId) {
    return Server.downloadUrl(`/api/acts/${actId}/download?t=${Date.now()}`);
  }
  static async generate(actId) {
    return await Server.get(`/acts/${actId}/generate`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    });
  }
  static async upload(actId, files) {
    const formData = new FormData();
    for (const file of files) {
      formData.append('files[]', file);
    }
    return await Server.post(`/acts/${actId}/upload`, formData).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    });
  }
  static async toggleAcceptedStatus(actId) {
    return await Server.get(`/acts/accepted-status/${actId}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    });
  }
  static async togglePaidStatus(actId) {
    return await Server.get(`/acts/paid-status/${actId}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(() => {
      return false;
    });
  }
  static async getMonths() {
    return await Server.get('/acts/months').then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
}
