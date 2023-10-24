import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiHistoryService {
  /**
   * Проверка кредитной истории для заявок с признаком 'Автопредложение'
   *
   * @param {int} bidId
   */
  static getHistory(bidId) {
    return Server.get('/bids/' + bidId + '/history')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      });
  }
}
