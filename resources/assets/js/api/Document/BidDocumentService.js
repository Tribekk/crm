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
   * @param pack
   * @returns {Promise<*>}
   */
  static async upload(documentId, files, pack) {
    const formData = new FormData();
    for (const file of files) {
      formData.append('files[]', file);
    }
    const url = pack ? `/documents/${pack}/${documentId}/upload` : `/documents/${documentId}/upload`;
    return await Server.post(url, formData).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

  /**
   * Генерировать документ
   *
   * @param documentId
   * @param pack
   * @returns {Promise<*>}
   */
  static async generate(documentId, pack) {
    return await Server.get(`/documents/${pack}/${documentId}/generate`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

  /**
   * Удалить документ (удалить файлы документа)
   *
   * @param documentId
   * @param pack
   * @returns {Promise<*>}
   */
  static async remove(documentId, pack) {
    return await Server.delete(`/documents/${pack}/${documentId}`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

}
