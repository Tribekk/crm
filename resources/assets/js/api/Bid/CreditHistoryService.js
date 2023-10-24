import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiCreditHistoryService {
  /**
   * Проверка кредитной истории для заявок с признаком 'Автопредложение'
   *
   * @param {int} bidId
   */
  static checkAuto(bidId) {
    return Server.post('/bids/' + bidId + '/credit-history/check-auto')
      .then(response => {
        return Promise.resolve(response.data.data.result);
      });
  }
}
