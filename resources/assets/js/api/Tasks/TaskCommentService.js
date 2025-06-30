import Server from '@app/util/Server';

Server.Init();

export default class ApiTaskCommentService {
  static async get(taskId) {
    return await Server.get(`task/${taskId}/comments`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async create(taskId, message, files) {
    const formData = new FormData();
    formData.append('message', message);
    for (const file of files) {
      formData.append('attachments[]', file);
    }
    return await Server.post(`task/${taskId}/comments`, formData).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async update(taskId, commentId, message) {
    return await Server.put(`task/${taskId}/comments/${commentId}`, {message}).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async delete(taskId, commentId) {
    return await Server.delete(`task/${taskId}/comments/${commentId}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async download(taskId, commentId, file) {
    const url = `task/${taskId}/comments/${commentId}/files/${file.id}?t=${Date.now()}`;
    return Server.download(url, file.name);
  }

  static async uploadAttachments(taskId, commentId, files) {
    const formData = new FormData()
    for (const file of files) {
      formData.append('attachments[]', file);
    }
    return await Server.post(`task/${taskId}/comments/${commentId}/upload`, formData).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

  static async removeAttachment(taskId, commentId, file) {
    return await Server.delete(`task/${taskId}/comments/${commentId}/files/${file.id}`).then((response) => {
      return Promise.resolve(response.data.data);
    })
  }

}
