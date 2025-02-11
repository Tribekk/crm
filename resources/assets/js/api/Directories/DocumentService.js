import Server from '@app/util/Server';

Server.Init();

export default class ApiDocumentService {
  static async getAll() {
    return await Server.get('/documents').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async show(id) {
    return await Server.get(`/documents/${id}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async create(data) {
    return await Server.post('/documents', data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async update(id, data) {
    return await Server.patch(`/documents/${id}`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async priority(documents) {
    return await Server.post(`/documents/priority`, {documents}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async delete(id) {
    return await Server.delete(`/documents/${id}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }
}
