import Server from '@app/util/Server';

Server.Init();

export default class BrokerWinnerService {
  static async list(filter, sort, perPage, cursor) {
    return await Server.post('broker/winners', {
      filter,
      sort,
      per_page: perPage,
      cursor
    }).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async get(id) {
    return await Server.get(`broker/winner/${id}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }
}
