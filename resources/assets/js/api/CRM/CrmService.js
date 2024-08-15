import Server from '@app/util/Server';

Server.Init();

export default class CrmService {

  static async companies() {
    return await Server.get('crm/v1/companies').then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'При выполнении запроса произошла ошибка');
    })
  }

  static async createCompany(data) {
    return await Server.post('crm/v1/company', data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'При выполнении запроса произошла ошибка');
    })
  }

  static async deleteCompany(id) {
    return await Server.delete(`crm/v1/company/${id}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'При выполнении запроса произошла ошибка');
    })
  }

  static async getBoards() {
    return await Server.get('crm/v1/boards').then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getBoard(boardId) {
    return await Server.get(`crm/v1/boards/${boardId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async deals(filter, page, limit) {
    return await Server.post('crm/v1/deals', {filter, page, limit}).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'При выполнении запроса произошла ошибка');
    })
  }

  static async getPossibleResponsibleUsers() {
    return await Server.get(`crm/v1/deals/possible-responsible-users`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDeal(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}`).then((response) => {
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
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'При выполнении запроса произошла ошибка');
    })
  }

  static async changeDealState(id, data) {
    return await Server.post(`crm/v1/deal/${id}/state`, data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async deleteDealState(id) {
    return await Server.delete(`crm/v1/deal/${id}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'При выполнении запроса произошла ошибка');
    })
  }
}
