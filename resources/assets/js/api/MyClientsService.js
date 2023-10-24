import Server from '@app/util/Server';

Server.Init();

export default class ApiMyClientsService {

  static async index() {
    return await Server.get('/my-clients/index')
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async save(data) {
    return await Server.post('/my-clients/save', data)
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async edit(uuid) {
    return await Server.get(`/my-clients/edit/${uuid}`)
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async sendToDigitalFace(data) {
    return await Server.post('/my-clients/sent-to-df', data)
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
