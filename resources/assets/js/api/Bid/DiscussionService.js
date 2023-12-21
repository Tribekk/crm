import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiDiscussionService {

  static getDiscussion(bidId) {
    return Server.get('/bids/' + bidId + '/discussion')
      .then(response => {
        return Promise.resolve(response.data.data.discussion);
      });
  }

  /**
   * Чат прочитан
   *
   * @param {int} bidId
   */
  static readChat(bidId) {
    return Server.post('/bids/' + bidId + '/discussion/read')
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static postMessage(bidId, data) {
    return Server.post('/bids/' + bidId + '/discussion', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static getSigningInfo(bidId) {
    return Server.get('/bids/' + bidId + '/discussion/ecp/signing-info')
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static getBase64Documents(bidId) {
    return Server.get('/bids/' + bidId + '/discussion/ecp/base64-documents')
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static saveSignedDocuments(bidId, data) {
    return Server.post('/bids/' + bidId + '/discussion/ecp/save-signed-documents', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static deleteSigningMessage(bidId, data) {
    const query = new URLSearchParams(data).toString()
    return Server.delete('/bids/' + bidId + '/discussion/ecp/signing-message?' + query)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static makeDownloadUrl(bidId, {storedName, originalName, messageId}) {
    const url = `/api/bids/${bidId}/discussion/file?storedName=${storedName}&originalName=${originalName}&t=${Date.now()}&messageId=${messageId}`
    return Server.downloadUrl(url);
  }

}
