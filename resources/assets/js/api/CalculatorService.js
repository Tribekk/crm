import Server from '@app/util/Server';

Server.Init();

export default class ApiCalculatorService {

  static async calc(data) {
    return await Server.post('/calculator/calc', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getList() {
    return await Server.get('/calculator')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
