import Server from '@app/util/Server';

Server.Init();

export default class ApiDealCommentService {
  static async get(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/comments`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async create(dealId, message, files) {
    const formData = new FormData();
    formData.append('message', message);
    for (const file of files) {
      formData.append('attachments[]', file);
    }
    return await Server.post(`crm/v1/deal/${dealId}/comments`, formData).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async update(dealId, commentId, message) {
    return await Server.put(`crm/v1/deal/${dealId}/comments/${commentId}`, {message}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async delete(dealId, commentId) {
    return await Server.delete(`crm/v1/deal/${dealId}/comments/${commentId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async download(dealId, commentId, file) {
    const url = `crm/v1/deal/${dealId}/comments/${commentId}/files/${file.id}?t=${Date.now()}`;
    return Server.download(url, file.name);
  }

  static async uploadAttachments(dealId, commentId, files) {
    const formData = new FormData()
    for (const file of files) {
      formData.append('attachments[]', file);
    }
    return await Server.post(`crm/v1/deal/${dealId}/comments/${commentId}/upload`, formData).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async removeAttachment(dealId, commentId, file) {
    return await Server.delete(`crm/v1/deal/${dealId}/comments/${commentId}/files/${file.id}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

}
