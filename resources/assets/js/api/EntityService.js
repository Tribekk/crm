import Server from '@app/util/Server';

Server.Init();

export default class ApiEntityService {
  static getEntityShortInfo(inn) {
    return Server.get('/entity/load?inn=' + inn)
      .then(response => {
        return Promise.resolve(response.data.data)
      })
      .catch(() => {
        return Promise.reject()
      })
  }

  static async all(data) {
    return await Server.post('/entity', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }
}
