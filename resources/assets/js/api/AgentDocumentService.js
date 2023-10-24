import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentDocumentService {

  static async getAuthDocuments() {
    return await Server.get(`/auth/agent/documents`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async getDocuments(id) {
    return await Server.get(`/agents/${ id }/documents`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async generateAuthDocument(name) {
    return await Server.get(`/auth/agent/documents/generate?document=${ name }`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static async uploadDocument(data) {
    return await Server.post(`/auth/agent/documents/upload`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Кодировать документы перед подписанием
   *
   * @returns {Promise<*>}
   */
  static async codeDocuments() {
    return await Server.get(`/auth/agent/documents/code`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  /**
   * Сохранить подписанные документы
   *
   * @returns {Promise<*>}
   */
  static async saveSignedDocuments(data) {
    return await Server.post(`/auth/agent/documents/saveSigned`, data).then(response => {
      return Promise.resolve(response.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }
}
