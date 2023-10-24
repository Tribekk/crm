import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiClientSigningService {

  static async getBidInfo() {
    return await Server.get('client/signing/bid/info')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async applySignature(data) {
    return await Server.post('client/signing/documents/apply-signature', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async getSigningDocumentsList() {
    return await Server.get('client/signing/documents/list')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async getHashedSigningDocumentsList() {
    return await Server.get('client/signing/documents/hashed-list')
      .then(response => {
        return Promise.resolve(response.data.data.documents);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

}
