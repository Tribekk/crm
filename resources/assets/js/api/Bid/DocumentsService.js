import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiDocumentsService {

  static makeDownloadUrl(bidId, documentName) {
    const url = `/api/bids/${bidId}/documents/download?name=${documentName}&t=${Date.now()}`
    return Server.downloadUrl(url);
  }

  static makeTemplateDownloadUrl(bidId, documentName) {
    return Server.downloadUrl(`/api/bids/${bidId}/documents/download/template?template_name=${documentName}&t=${Date.now()}`);
  }
}
