import Server from '@app/util/Server';

Server.Init();

export default class ApiAddressService {

  /**
   * Конвертируем адрес из dadata в формат адреса для бэка: \App\Models\Base\Address
   *
   * @param data
   * @returns {Promise<unknown>}
   */
  static async convertDaDataAddress(data) {
    return await Server.post(`/dadata/format-dadata-to-address`, data)
      .then(response => {
        return Promise.resolve(response.data.data.address);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Получить подсказки для адреса через dadata suggest/address
   *
   * @param {String} address
   * @returns {Promise<unknown>}
   */
  static async getAddressSuggestions(address) {
    return await Server.get(`/dadata/suggest/address?string=${address}`)
      .then(response => {
        return Promise.resolve(response.data.data.list);
      })
      .catch((error) => {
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
    return await Server.get(`/dadata/suggest/fms-unit?string=${code}`)
      .then(response => {
        return Promise.resolve(response.data.data.list);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Прогнать строку адреса через DaData::cleanAddress
   *
   * @param {String} addressString
   * @returns {Promise<unknown>}
   */
  static async getCleanAddress(addressString) {
    return await Server.get(`/dadata/clean/address?string=${addressString}`)
      .then(response => {
        return Promise.resolve(response.data.data.address);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

}
