import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiEcpService {

  static makeDownloadSignatureUrl(bidId, signatureId) {
    const url = `/bids/${bidId}/documents/signatures/${signatureId}/download?t=${Date.now()}`
    return Server.apiUrl(url);
  }

  static makeValidateSignatureUrl(bidId, signatureId) {
    const url = `/bids/${bidId}/documents/signatures/${signatureId}/validate`
    return Server.apiUrl(url);
  }

}
