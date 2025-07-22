import Server from '@app/util/Server';

Server.Init();

/**
 * Списки
 */
export default class ApiListService {
  /**
   * Типы документов
   * @returns {Promise<*>}
   */
  static async documentTypes() {
    return await Server.get('/list/document-types').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Объекты документов
   * @returns {Promise<*>}
   */
  static async documentObjects() {
    return await Server.get('/list/document-objects').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Объекты документов
   * @returns {Promise<*>}
   */
  static async documentGenerators() {
    return await Server.get('/list/document-generators').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Объекты документов
   * @returns {Promise<*>}
   */
  static async documentGeneratorMethods() {
    return await Server.get('/list/document-generator-methods').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Объекты документов
   * @returns {Promise<*>}
   */
  static async documentPackages() {
    return await Server.get('/list/document-packages').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Организационно-правовые формы
   * @returns {Promise<*>}
   */
  static async opfList() {
    return await Server.get('/list/opf').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Типы БГ/продукта
   * @returns {Promise<*>}
   */
  static async dealProductPurpose() {
    return await Server.get('/list/deal-product-purpose').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Типы для учета рабочего времени
   * @returns {Promise<*>}
   */
  static async timeSheetType() {
    return await Server.get('/list/timesheet-type').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Уведомления
   * @returns {Promise<*>}
   */
  static async notification() {
    return await Server.get('/list/notification').then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
