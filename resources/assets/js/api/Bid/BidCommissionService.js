import Server from '@app/util/Server';

Server.Init();

export default class ApiBidCommissionService {
  /**
   * Получить сведения о комиссии по заявке
   *
   * @returns {Promise<*>}
   * @param bidId
   */
  static async get(bidId) {
    return await Server.get('/bids/' + bidId + '/commission').then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Изменить банк
   *
   * @returns {Promise<*>}
   * @param bidId
   * @param bank
   */
  static async updateBank(bidId, bank) {
    return await Server.post('/bids/' + bidId + '/commission/bank', {bank}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Изменить % банка
   *
   * @returns {Promise<*>}
   * @param bidId
   * @param value
   */
  static async updateTariffValue(bidId, value) {
    return await Server.post('/bids/' + bidId + '/commission/tariff-value', {value}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
  /**
   * Изменить КВ, % агента
   *
   * @returns {Promise<*>}
   * @param bidId
   * @param value
   */
  static async updateRewardPercent(bidId, value) {
    return await Server.post('/bids/' + bidId + '/commission/reward-percent', {value}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
}
