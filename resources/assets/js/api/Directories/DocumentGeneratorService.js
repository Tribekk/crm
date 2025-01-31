import Server from '@app/util/Server';

Server.Init();

export default class ApiDocumentGeneratorService {
  static async getAll(documentId) {
    return await Server.get(`/document-generators/${documentId}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async create(documentId, data) {
    return await Server.post(`/document-generators/${documentId}`, data).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async update(generators) {
    return await Server.patch('/document-generators', {generators}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async delete(id) {
    return await Server.delete(`/document-generators/${id}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async upload(file) {
    const formData = new FormData();
    formData.set('file', file);
    return await Server.post(`/document-generators/upload`, formData).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async download(generator) {
    const url = `/document-generators/${generator.id}/download?t=${Date.now()}`;
    return Server.download(url, `${generator.title}.${generator.extension}`);
  }
}
