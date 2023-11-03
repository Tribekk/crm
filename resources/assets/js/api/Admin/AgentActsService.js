import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentActsService {

  static async getActs(data) {
    return await Server.post('/acts', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      });
  }

  static async getActBase64(actId) {
    return await Server.get(`/acts/${actId}/base64`)
      .then(response => {
        return response.data.data.base64;
      })
  }

  static async saveSignature(actId, data) {
    return await Server.post(`/acts/${actId}/signature`, data);
  }

  static async getList(data) {
    return await Server.post('/acts', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(error => {
        return Promise.reject(error);
      });
  }

  static async getStatistic(data) {
    return await Server.post('/acts/statistic', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(() => {
        return false;
      });
  }

  static async refreshDocuments(actId) {
    return await Server.post(`/acts/${actId}/refresh`)
      .then((response) => {
        return Promise.resolve(response.data.data);
      });
  }

  static async refreshAct(actId) {
    return await Server.post(`/acts/${actId}/refresh-act`)
      .then((response) => {
        return Promise.resolve(response.data.data);
      });
  }

  static async refreshInvoice(actId) {
    return await Server.post(`/acts/${actId}/refresh-invoice`)
      .then((response) => {
        return Promise.resolve(response.data.data);
      });
  }

  static async refreshPaymentInvoice(actId) {
    return await Server.post(`/acts/${actId}/refresh-payment-invoice`)
      .then((response) => {
        return Promise.resolve(response.data.data);
      });
  }

  static async updateAct(actId, data) {
    return await Server.post(`/acts/${actId}/update`, data);
  }

  static async generateActs(data) {
    return await Server.post(`/acts/generate/range`, data);
  }

  static async hideMonthFromAgents(data) {
    return await Server.post(`/acts/hide`, data);
  }

  /**
   * Загрузка акта
   *
   * @param actId
   * @param file
   * @returns {Promise<AxiosResponse<any>>}
   */
  static async uploadAct(actId, file) {

    const form = new FormData();
    form.append('act', file);

    return await Server.post(`/acts/upload/act/${actId}`, form);
  }

  /**
   * Загрузка счета
   *
   * @param actId
   * @param file
   * @returns {Promise<AxiosResponse<any>>}
   */
  static async uploadPaymentInvoice(actId, file) {

    const form = new FormData();
    form.append('payment_invoice', file);

    return await Server.post(`/acts/upload/payment-invoice/${actId}`, form);
  }

  /**
   * Загузка счета-фактуры
   *
   * @param actId
   * @param file
   * @returns {Promise<AxiosResponse<any>>}
   */
  static async uploadInvoice(actId, file) {

    const form = new FormData();
    form.append('invoice', file);

    return await Server.post(`/acts/upload/invoice/${actId}`, form);
  }

  static async togglePaidStatus(actId, data) {
    return await Server.post(`/acts/paid-status/${actId}`, data);
  }

  static async changeActCommission(actId, data) {
    return await Server.post(`/acts/update/commission/${actId}`, data);
  }

  static async changeActBidCount(actId, data) {
    return await Server.post(`/acts/update/bid-count/${actId}`, data);
  }

  static async changeActBidSum(actId, data) {
    return await Server.post(`/acts/update/bid-sum/${actId}`, data);
  }

  static async createAct(data) {
    return await Server.post(`/acts/create`, data)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

}
