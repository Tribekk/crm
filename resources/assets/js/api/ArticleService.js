import Server from '@app/util/Server';

Server.Init();

export default class ApiArticleService {

  static async show(id) {
    return await Server.get('/articles/'+id)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
