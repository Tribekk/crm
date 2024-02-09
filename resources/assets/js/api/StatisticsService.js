import Server from '@app/util/Server';

Server.Init();

export default class ApiStatisticsService {
  /**
   * Список выпущенных заявок
   *
   * @param filter
   * @returns {Promise<*>}
   */
  static async getLastReleasedBids(filter) {
    return await Server.post('/statistic/bids/last-released', {filter}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Количество заявок, сгруппированные по статусам
   *
   * @returns {Promise<*>}
   */
  static async bidsStatusesCount() {
    return await Server.post('/statistic/bids/statuses-count').then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
}
