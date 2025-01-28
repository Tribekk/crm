import Server from '@app/util/Server';

Server.Init();

export default class CrmDocumentService {
  static async getAccountDocuments(dealId) {
    return await Server.get(`crm/v1/deal/${dealId}/accounting-documents`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async downloadAccountDocument(dealId, document) {
    const url = `crm/v1/deal/${dealId}/accounting-documents/${document.id}?t=${Date.now()}`;
    return Server.download(url, document.filename);
  }

  static async uploadAccountDocument(dealId, documentId, file) {
    const formData = new FormData();
    formData.append('file', file);
    formData.append('documentId', documentId);
    return await Server.post(`crm/v1/deal/${dealId}/accounting-documents`, formData).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async generateAccountDocumentByDocument(dealId, documentId) {
    return await Server.put(`crm/v1/deal/${dealId}/accounting-documents/document/${documentId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async generateAccountDocument(dealId, documentId) {
    return await Server.put(`crm/v1/deal/${dealId}/accounting-documents/${documentId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async deleteAccountDocument(dealId, document) {
    return await Server.delete(`crm/v1/deal/${dealId}/accounting-documents/${document.id}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }
}
