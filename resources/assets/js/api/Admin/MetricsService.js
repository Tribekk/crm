import Server from '@app/util/Server';

Server.Init();

export default class ApiMetricsService {

  static async getYandexMetrics() {
    return await Server.get(`/metrics/yandex`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }



}
