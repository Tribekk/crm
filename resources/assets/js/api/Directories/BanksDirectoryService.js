import Server from '@app/util/Server';

Server.Init();

export default class BanksDirectoryService {
  static async index() {
    return await Server.get('/directory/bank').then((response) => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }
}
