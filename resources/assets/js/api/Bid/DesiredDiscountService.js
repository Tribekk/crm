import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiDesiredDiscountService {

  /**
   * Запросить скидку у банка
   *
   * @param {number} bidId
   * @param {object} parameters
   */
  static requestDesiredDiscount(bidId, parameters) {
    return Server.post(`/bids/${bidId}/commission/desired-discount/request`, parameters);
  }

  /**
   * Рассчитать итоговую комиссию с учетом желаемой скидки
   *
   * @param {number} bidId
   * @param {number} desiredDiscount - желаемая скидка в рублях
   */
  static calculateDesiredCommission(bidId, desiredDiscount) {
    return Server.post(`/bids/${bidId}/commission/desired-discount/calculate`, {desiredDiscount})
      .then(response => response.data.data);
  }

}
