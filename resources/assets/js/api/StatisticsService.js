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

  static async bidsReleasedMonth() {
    return await Server.get('/statistic/released/month')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getStatistics(month, year) {
    let data = {
      'month': month,
      'year': year,
    }
    return await Server.getSerializer('/statistic/all/statistic', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async bidsStatusesStatistic(month, year) {
    let data = {
      'month': month,
      'year': year,
    }
    return await Server.getSerializer('/statistic/statuses', data)
      .then(response => {
        return response.data.data;
      })
      .catch((e) => {
        return e.response ?? false;
      })
  }

  static async getAnalyticsSomeMonths() {
    let data = {
      type: 'some'
    }
    return await Server.getSerializer('/statistic/all/statistic', data)
      .then(responce => {
        return responce.data.data;
      })
      .catch((e) => {
        return e.response ?? false;
      });
  }

  static async bidsReleased(filter = {}) {
    return await Server.getSerializer('/statistic/released', {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async funnelCreatedCountBids( filter = {}) {
    return await Server.getSerializer(`/statistic/bids/funnel/created-count`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async funnelCreatedSumBids( filter = {}) {
    return await Server.getSerializer(`/statistic/bids/funnel/created-sum`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getAverageRate( filter = {}) {
    return await Server.getSerializer(`/statistic/average-rate`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getConversion( filter = {}) {
    return await Server.getSerializer(`/statistic/conversion`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getIncome( filter = {}) {
    return await Server.getSerializer(`/statistic/income`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getMain( filter = {}) {
    return await Server.getSerializer(`/statistic/main`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getBanksGroupByStatus( filter = {}) {
    return await Server.getSerializer(`/statistic/banks/group-by-status`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

}
