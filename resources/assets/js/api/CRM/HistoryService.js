import Server from '@app/util/Server';

Server.Init();

export default class ApiHistoryService {

  static async getDealHistory(dealId) {
    return await Server.get(`history/deal/${dealId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getTaskHistory(taskId) {
    return await Server.get(`history/task/${taskId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getCompanyHistory(companyId) {
    return await Server.get(`history/company/${companyId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }
}
