import Server from '@app/util/Server';

Server.Init();

export default class ApiFeedbackService {
  static async create(data) {
    return await Server.post('/feedback/new', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
