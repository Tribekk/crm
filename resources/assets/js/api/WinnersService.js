import Server from '@app/util/Server';

Server.Init();

export default class ApiWinnersService {

  static async getList(data) {
    return await Server.getSerializer('/winners', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }
}
