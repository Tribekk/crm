import Server from '@app/util/Server';

Server.Init();

export default class ApiSearchService {
  static async get(query) {
    return await Server.getSerializer('/search', {query})
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
