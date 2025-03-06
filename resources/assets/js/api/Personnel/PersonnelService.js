import Server from '@app/util/Server';

Server.Init();

export default class ApiPersonnelService {
  static async getProductionCalendarToday() {
    return await Server.get('personnel/production-calendar/today').then(response => {
      return Promise.resolve(response.data.data);
    })
  }
  static async getProductionCalendar(year) {
    return await Server.get(`personnel/production-calendar/${year}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
  static async getVacations(year, month) {
    return await Server.get(`personnel/vacation/${year}/${month}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
  static async addVacations(userId, date) {
    return await Server.post(`personnel/vacation/add`, {userId, date}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
  static async removeVacations(userId, date) {
    return await Server.post(`personnel/vacation/remove`, {userId, date}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
