import Server from '@app/util/Server';

Server.Init();

export default class ApiAddressService {
  /**
   * Получить подсказки для адреса через dadata suggest/address
   *
   * @param {String} address
   * @returns {Promise<unknown>}
   */
  static async getAddressSuggestions(address) {
    return await Server.get(`/dadata/suggest/address?string=${address}`).then(response => {
      return Promise.resolve(response.data.data.list);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  /**
   * Получить подсказки по коду подразделения через dadata suggest/fms_unit
   *
   * @param {String} code
   * @returns {Promise<unknown>}
   */
  static async getFmsSuggestions(code) {
    return await Server.get(`/dadata/suggest/fms-unit?string=${code}`).then(response => {
      return Promise.resolve(response.data.data.list);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }
}
