import Server from '@app/util/ServerV2';

Server.Init();
export default class BidIndividualDocumentService {
  /**
   * Получить библиотеку доступных документов анкеты
   *
   * @returns {Promise<*>}
   */
  static async getEnums() {
    return await Server.get(`/documents/individual`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

  /**
   * Создать индивидуальный документ для заявки
   *
   * @returns {Promise<*>}
   * @param bidId
   * @param data
   */
  static async create(bidId, data) {
    return await Server.post(`/documents/individual/${bidId}`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

  /**
   * Изменить индивидуальный документ для заявки
   *
   * @returns {Promise<*>}
   * @param bidDocumentId
   * @param data
   */
  static async update(bidDocumentId, data) {
    return await Server.put(`/documents/individual/${bidDocumentId}`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }

  /**
   * Удалить индивидуальный документ для заявки
   *
   * @returns {Promise<*>}
   * @param bidDocumentId
   */
  static async delete(bidDocumentId) {
    return await Server.delete(`/documents/individual/${bidDocumentId}`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    });
  }
}
