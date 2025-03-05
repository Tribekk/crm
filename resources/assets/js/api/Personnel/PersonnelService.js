import Server from '@app/util/Server';

Server.Init();

export default class ApiPersonnelService {
  static async getProductionCalendar(year) {
    return await Server.get(`personnel/production-calendar/${year}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
