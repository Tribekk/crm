import Server from '@app/util/Server';

Server.Init();

export default class CrmService {
  static async getDealYears() {
    return await Server.get(`crm/v1/deals/years`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getAllStates() {
    return await Server.get(`crm/v1/boards/states`).then((response) => {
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
    return await Server.getSerializer('crm/v1/deals', {filter, page, limit}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDealsWithCursor(filter, cursor = null, state = null) {
    return await Server.getSerializer('crm/v1/deals/cursor', {filter, cursor, state}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDeal(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async recalculateDeal(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/recalculate`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDealMails(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/mails`).then((response) => {
      if (response) return Promise.resolve(response.data?.data ?? []);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async downloadDealMailAttachment(dealId, attachment) {
    const url = `crm/v1/deal/${dealId}/mails/attachment/${attachment.id}?t=${Date.now()}`;
    return Server.download(url, attachment.title);
  }

  static async getDealCalls(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/calls`).then((response) => {
      if (response) return Promise.resolve(response.data?.data ?? []);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async updateDeal(dealId, data) {
    return await Server.patch(`crm/v1/deal/${dealId}`, data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDealsForBoard(boardId, filter) {
    return await Server.getSerializer(`crm/v1/board/${boardId}/deals`, {filter}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDealsForState(boardId, state, cursor, filter) {
    return await Server.getSerializer(`crm/v1/board/${boardId}/deals?state=${state}&cursor=${cursor}`, {filter}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getBoardStat(boardId, filter) {
    return await Server.getSerializer(`crm/v1/board/${boardId}/deals/stat`, {filter}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createDeal(data) {
    return await Server.post('crm/v1/deal', data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async deleteDeal(dealId) {
    return await Server.delete(`crm/v1/deal/${dealId}`).then((response) => {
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

  static async getDealRelated(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/related`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDealStatistics(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/statistics`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createTaskFromDeal(dealId, data) {
    return await Server.post(`crm/v1/deal/${dealId}/task`, data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getBids(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/bids`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createBid(dealId, data) {
    return await Server.post(`crm/v1/deal/${dealId}/bids`, data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDealAgents(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/agents`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async getDealComments(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/comments`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createDealComment(dealId, message, files) {
    const formData = new FormData();
    formData.append('message', message);
    for (const file of files) {
      formData.append('attachments[]', file);
    }
    return await Server.post(`crm/v1/deal/${dealId}/comments`, formData).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async updateDealComment(dealId, commentId, message) {
    return await Server.put(`crm/v1/deal/${dealId}/comments/${commentId}`, {message}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async uploadDealComment(dealId, commentId, files) {
    const formData = new FormData()
    for (const file of files) {
      formData.append('attachments[]', file);
    }
    return await Server.post(`crm/v1/deal/${dealId}/comments/${commentId}/upload`, formData).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

}
