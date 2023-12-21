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

  static makeDownloadSignatureUrl(bidId, signatureId) {
    const url = `/bids/${bidId}/documents/signatures/${signatureId}/download?t=${Date.now()}`
    return Server.apiUrl(url);
  }

  static makeValidateSignatureUrl(bidId, signatureId) {
    const url = `/bids/${bidId}/documents/signatures/${signatureId}/validate`
    return Server.apiUrl(url);
  }

}
