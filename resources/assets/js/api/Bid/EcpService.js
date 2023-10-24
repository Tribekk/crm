import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiEcpService {

  /**
   * @param bidId
   * @returns {Promise<*>}
   */
  static async getQuestionnaireDocumentsForSigning(bidId) {
    return await Server.get(`bids/${bidId}/documents/questionnaire/ecp/hashed-list`)
      .then(response => {
        return Promise.resolve(response.data.data.documents);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  /**
   * @param bidId
   * @returns {Promise<*>}
   */
  static async getQuestionnaireRemainingDocumentsForSigning(bidId) {
    return await Server.get(`bids/${bidId}/documents/questionnaire/ecp/remaining-hashed-list`)
      .then(response => {
        return Promise.resolve(response.data.data.documents);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async getOfferDocumentsForSigning(bidId) {

    return await Server.get(`bids/${bidId}/documents/offer/ecp/hashed-list`)
      .then(response => {
        return Promise.resolve(response.data.data.documents);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async saveSignedQuestionnaireDocuments(bidId, data) {

    return await Server.post(`bids/${bidId}/documents/questionnaire/ecp/signatures`, data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async saveSignedOfferDocuments(bidId, data) {

    return await Server.post(`bids/${bidId}/documents/offer/ecp/signatures`, data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static makeDownloadSignatureUrl(bidId, signatureId) {
    const url = `/bids/${bidId}/documents/signatures/${signatureId}/download?t=${Date.now()}`
    return Server.apiUrl(url);
  }

  static makeValidateSignatureUrl(bidId, signatureId) {
    const url = `/bids/${bidId}/documents/signatures/${signatureId}/validate`
    return Server.apiUrl(url);
  }

}
