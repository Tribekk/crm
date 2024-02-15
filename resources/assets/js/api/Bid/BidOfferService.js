import Server from '@app/util/Server';

Server.Init();

export default class ApiBidOfferService {
  /**
   * Получить все предложения по заявке
   *
   * @returns {Promise<*>}
   * @param bidId
   */
  static async get(bidId) {
    return await Server.get(`/offer/${bidId}`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Создать предложение
   *
   * @returns {Promise<*>}
   * @param bidId
   * @param bank
   */
  static async create(bidId, bank = null) {
    return await Server.put(`/offer/${bidId}`, { bank }).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Изменить выбор предложения
   *
   * @returns {Promise<*>}
   * @param offerId
   * @param bank
   */
  static async toggleSelect(offerId, bank) {
    return await Server.post(`/offer/${offerId}/toggle`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Изменить банк
   *
   * @returns {Promise<*>}
   * @param offerId
   * @param bank
   */
  static async updateBank(offerId, bank) {
    return await Server.post(`/offer/${offerId}/bank`, {bank}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Изменить % банка
   *
   * @returns {Promise<*>}
   * @param offerId
   * @param value
   */
  static async updateTariffValue(offerId, value) {
    return await Server.post(`/offer/${offerId}/tariff-value`, {value}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Изменить желаемый % банка
   *
   * @returns {Promise<*>}
   * @param offerId
   * @param value
   */
  static async updateDesiredTariffValue(offerId, value) {
    return await Server.post(`/offer/${offerId}/desired/tariff-value`, {value}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Изменить КВ, % агента
   *
   * @returns {Promise<*>}
   * @param offerId
   * @param value
   */
  static async updateRewardPercent(offerId, value) {
    return await Server.post(`/offer/${offerId}/reward-percent`, {value}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Изменить желаемый КВ, % агента
   *
   * @returns {Promise<*>}
   * @param offerId
   * @param value
   */
  static async updateDesiredRewardPercent(offerId, value) {
    return await Server.post(`/offer/${offerId}/desired/reward-percent`, {value}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Удалить предложение
   *
   * @returns {Promise<*>}
   * @param offerId
   * @param value
   */
  static async remove(offerId, value) {
    return await Server.delete(`/offer/${offerId}`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Удалить предложение
   *
   * @returns {Promise<*>}
   * @param offerId
   */
  static async removeDesired(offerId) {
    return await Server.delete(`/offer/${offerId}/desired`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Утвердить предложение
   *
   * @returns {Promise<*>}
   * @param offerId
   */
  static async approveDesired(offerId) {
    return await Server.get(`/offer/${offerId}/desired/approve`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
}
