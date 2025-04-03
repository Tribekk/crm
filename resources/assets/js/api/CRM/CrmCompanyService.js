import Server from '@app/util/Server';

Server.Init();

export default class CrmCompanyService {

  static async companies(filter, page, limit, sort) {
    return await Server.getSerializer('crm/v1/companies', {filter, page, limit, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getCompany(companyId) {
    return await Server.get(`crm/v1/company/${companyId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createCompany(data) {
    return await Server.post('crm/v1/company', data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async updateCompany(companyId, data) {
    return await Server.patch(`crm/v1/company/${companyId}`, data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async searchCompanies(query) {
    return await Server.get(`crm/v1/companies/search?name=${query}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async deleteCompany(companyId) {
    return await Server.delete(`crm/v1/company/${companyId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getCompanyHistory(companyId) {
    return await Server.get(`crm/v1/company/${companyId}/history`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getCompanyDeals(companyId) {
    return await Server.get(`crm/v1/company/${companyId}/deals`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getCompanyStatistics(companyId) {
    return await Server.get(`crm/v1/company/${companyId}/statistics`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createTaskFromCompany(companyId, data) {
    return await Server.post(`crm/v1/company/${companyId}/task`, data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async addCompanyComment(companyId, message) {
    return await Server.post(`crm/v1/company/${companyId}/comment`, {message}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }
}
