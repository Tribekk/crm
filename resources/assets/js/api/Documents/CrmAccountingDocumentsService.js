import Server from '@app/util/Server';

Server.Init();

export default class CrmAccountingDocumentsService {
  static async list(filter, page, limit, sort) {
    return await Server.getSerializer('crm/v1/accounting-documents', {filter, page, limit, sort}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
