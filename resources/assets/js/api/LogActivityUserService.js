import Server from '@app/util/Server';

Server.Init();

export default class ApiLogActivityUserService {
  static async getList(data) {
    return await Server.getSerializer('/logs/activity/users', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
