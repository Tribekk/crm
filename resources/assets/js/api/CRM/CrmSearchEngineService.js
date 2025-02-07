import Server from '@app/util/Server';

Server.Init();

export default class CrmSearchEngineService {
  static async search(data) {
    return await Server.getSerializer('crm/v1/search', data).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }
}
