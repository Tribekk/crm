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
  static async getTimesheet(year, month) {
    return await Server.get(`personnel/timesheet/${year}/${month}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
  static async updateTimesheet(userId, date, type, hours) {
    return await Server.post(`personnel/timesheet`, {userId, date, type, hours}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
  static async updateSalary(salaryId, data) {
    return await Server.patch(`personnel/salary/${salaryId}`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
  static async updateDepartmentIncomePlan(id, data) {
    return await Server.patch(`personnel/department-income/${id}`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
