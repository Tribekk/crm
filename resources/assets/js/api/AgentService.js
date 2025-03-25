import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentService {
  static async get() {
    return await Server.get('/agents').then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
}
