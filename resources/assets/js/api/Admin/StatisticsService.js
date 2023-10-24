import Server from '@app/util/Server';

Server.Init();

export default class ApiAdminStatisticsService {

  static async getWeekendDays(dateFrom, dateTo) {
    return await Server.getSerializer('/catalog/weekends', {dateFrom, dateTo})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getEvents(dateFrom, dateTo) {
    return await Server.getSerializer('/catalog/events', {dateFrom, dateTo})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getCreatedBidStatistic(filter) {
    return await Server.getSerializer('/statistic/bids/created', filter)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getConversion(filter) {
    return await Server.getSerializer('/statistic/bids/created/conversion', filter)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getReleasedBidStatistic(filter) {
    return await Server.getSerializer('/statistic/bids/released', filter)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async averageRates(filter) {
    return await Server.getSerializer('/statistic/bids/rates/average', filter)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async calendarStatistic(id) {
    return await Server.get('/statistic/user/' + id + '/calendar')
      .then(response => {
        return response.data.data;
      })
      .catch((e) => {
        return Promise.reject(e.response ?? null);
      })
  }

  static async monthStatistic(userId) {
    return await Server.get('/statistic/user/'+userId+'/all/month')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async bidsReleasedMonth(id) {
    return await Server.get('/statistic/user/' + id + '/bids/released-month')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async dailyStatistic() {
    return await Server.get('/statistic/bids/daily-status')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
