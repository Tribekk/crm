import Server from '@app/util/ServerV2';

Server.Init();
export default class BidDocumentService {
  /**
   * Получить документы заявки
   *
   * @param bidId
   * @returns {Promise<*>}
   */
  static async getDocuments(bidId) {
    return await Server.get(`/documents/${bidId}`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

  /**
   * Загрузить файлы документа
   *
   * @param documentId
   * @param files
   * @returns {Promise<*>}
   */
  static async upload(documentId, files) {
    const formData = new FormData();
    for (const file of files) {
      formData.append('files[]', file);
    }
    return await Server.post(`/documents/${documentId}/upload`, formData).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

  /**
   * Генерировать документ
   *
   * @param documentId
   * @returns {Promise<*>}
   */
  static async generate(documentId) {
    return await Server.get(`/documents/${documentId}/generate`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

  /**
   * Удалить документ (удалить файлы документа)
   *
   * @param documentId
   * @returns {Promise<*>}
   */
  static async remove(documentId) {
    return await Server.delete(`/documents/${documentId}`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

}
