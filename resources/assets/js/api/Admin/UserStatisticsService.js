import Server from '@app/util/Server';

Server.Init();

export default class UserStatisticsService {
  static async getStatisticsBidCount(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/bid-count`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getCreatedBid(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/bids/created`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getReleasedBid(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/bids/released`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getAverageRate(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/average-rate`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getFunnel(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/funnel`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getPercentageReleased(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/percentage-released`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getConversion(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/conversion`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getIncome(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/income`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getMain(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/main`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async funnelCreatedCountBids(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/bids/funnel/created-count`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async funnelCreatedSumBids(id, filter = {}) {
    return await Server.getSerializer(`/users/${ id }/statistic/bids/funnel/created-sum`, {...filter})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
