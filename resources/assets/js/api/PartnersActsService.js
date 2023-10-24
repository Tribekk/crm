import Server from '@app/util/Server';

Server.Init();
export default class ApiPartnersActsService {
  static getList(params) {
    return Server.get('/reports/release/list', { params })
      .then(response => response.data.data);
  }

  /**
   * @param {object} parameters
   * @returns {Promise<AxiosResponse<any>>}
   */
  static generateDocumentDelayed(parameters) {
    return Server.post(`/reports/release/generate-delayed`, parameters)
      .then(response => response.data.data);
  }

  /**
   * @param {String} reportMonth - format: Y-m-d
   * @returns {*}
   */
  static getPartnersActsConfigsForMonth(reportMonth) {
    return Server.get(`/reports/release/month-config/${reportMonth}`)
      .then(response => response.data.data);
  }

  /**
   * @param {Object} config
   * @returns {*}
   */
  static savePartnerActConfigForMonth(config) {
    console.log(config)
    return Server.post(`/reports/release/month-config/${config.reportMonth}`, config)
      .then(response => response.data.data);
  }

}
