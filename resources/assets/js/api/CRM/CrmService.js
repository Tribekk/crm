import Server from '@app/util/Server';

Server.Init();

export default class CrmService {

  static async companies() {
    return await Server.get('crm/v1/companies').then((response) => {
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

  static async searchCompanies(name) {
    return await Server.get(`crm/v1/companies/search?name=${name}`).then((response) => {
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

  static async getBoards() {
    return await Server.get('crm/v1/boards').then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getBoardsVerbose() {
    return await Server.get('crm/v1/boards/verbose').then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getBoard(boardId) {
    return await Server.get(`crm/v1/board/${boardId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDeals(filter, page, limit) {
    return await Server.post('crm/v1/deals', {filter, page, limit}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getAssignableUsers() {
    return await Server.get(`crm/v1/deals/assignable-users`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDeal(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async updateDeal(dealId, data) {
    return await Server.patch(`crm/v1/deal/${dealId}`, data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDealsForBoard(boardId) {
    return await Server.get(`crm/v1/board/${boardId}/deals`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createDeal(data) {
    return await Server.post('crm/v1/deal', data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDealAttachments(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/attachments`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async addDealAttachments(dealId, files) {
    const formData = new FormData();
    for (const file of files) {
      formData.append('attachments[]', file);
    }
    return await Server.post(`crm/v1/deal/${dealId}/attachments`, formData).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async addDealAttachmentFromCloud(dealId, sourceLocations) {
    return await Server.post(`crm/v1/deal/${dealId}/attachments/from-cloud`, {sourceLocations}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async deleteDealAttachment(dealId, attachmentIds) {
    return await Server.post(`crm/v1/deal/${dealId}/attachments/delete`, {attachmentIds}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async downloadDealAttachment(dealId, attachment) {
    const url = `crm/v1/deal/${dealId}/attachments/${attachment.id}?t=${Date.now()}`;
    return Server.download(url, attachment.title);
  }

  static async getDealHistory(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/history`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async addDealComment(dealId, message) {
    return await Server.post(`crm/v1/deal/${dealId}/comment`, {message}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createTaskFromDeal(dealId, data) {
    return await Server.post(`crm/v1/deal/${dealId}/task`, data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

}
