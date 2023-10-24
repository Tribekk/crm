import Server from '@app/util/Server';

Server.Init();

export default class ApiClientService {

  static async getAuthClient() {
    return await Server.get('/auth/client')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async updateAuthClient(data) {
    return await Server.post('/auth/client/update', data)
      .then((response) => {
        return response.status === 200
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
