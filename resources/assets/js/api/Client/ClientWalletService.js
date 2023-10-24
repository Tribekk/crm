import Server from '@app/util/Server';

Server.Init();

export default class ClientWalletService {

  /**
   * Получение выписчи по кошельку
   * @returns {Promise<unknown>}
   */
  static async getHistory( filter) {
    return await Server.getSerializer('/wallet/history', {filter})
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Получение выписчи по кошельку
   * @returns {Promise<unknown>}
   */
  static async activate() {
    return await Server.post('/wallet/activate')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

}
