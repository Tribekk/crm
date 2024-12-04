import Server from '@app/util/Server';

Server.Init();

export default class ApiAnalytics {
  /**
   * Аналитика "Созданные заявки"
   * @returns {Promise<*>}
   * @param filter
   */
  static async getCreatedBids(filter) {
    return await Server.getSerializer('v1/analytics/created-bids', filter).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

}
