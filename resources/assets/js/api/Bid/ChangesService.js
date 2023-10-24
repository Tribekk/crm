import Server from '@app/util/ServerV2';
import qs from 'qs';

Server.Init();

export default class ApiChangesService {

  static getChanges(bidId) {
    return Server.get(`/bids/${bidId}/changes`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }

  static createChange(bidId) {
    return Server.post(`/bids/${bidId}/changes`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }

  static sendToBank(bidId, data) {
    return Server.post(`/bids/${bidId}/changes/send-to-bank`, data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }

  static makeDownloadUrl(bidId, changeNumber, documentName) {
    const query = new URLSearchParams({
      changeNumber, t: Date.now(),
    });

    const url = `/bids/${bidId}/changes/documents/${documentName}/download?${query}`;
    return Server.downloadUrl(url);
  }

  /**
   * @param {int} bidId
   * @param {int} changeNumber
   * @param {string} documentName
   * @param {string} type - (client/bank)
   * @returns {string}
   */
  static makeSignedDownloadUrl(bidId, changeNumber, documentName, type) {
    const query = new URLSearchParams({
      changeNumber, type, t: Date.now(),
    });
    const url = `/bids/${bidId}/changes/documents/${documentName}/download-signed?${query}`;
    return Server.downloadUrl(url);
  }

  /**
   * @param bidId
   * @param changeNumber
   * @param documentName
   * @param file
   *
   * @returns {Promise<*>}
   */
  static async uploadDocument(bidId, {changeNumber, documentName, file}) {

    const form = new FormData();

    form.set('documentName', documentName);
    form.set('documentContent', file);
    form.set('changeNumber', changeNumber);

    return await Server.post(`/bids/${bidId}/changes/documents/${documentName}/upload`, form)
      .then(() => {
        return Promise.resolve();
      });
  }

  static getEcpHashes(bidId, documents) {

    const query = qs.stringify({documents});

    return Server.get(`/bids/${bidId}/changes/documents/ecp/hashed-list?${query}`)
      .then(response => {
        return Promise.resolve(response.data.data.documents);
      })
  }

  static saveSignatures(bidId, data) {

    return Server.post(`/bids/${bidId}/changes/documents/ecp/signatures`, data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }

}
