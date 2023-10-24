import Server from '@app/util/Server';

Server.Init();

export default class ApiCommentService {
  static async getComments(subjectId, subjectType) {
    return await Server.getSerializer('/comments', {subjectId, subjectType})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }
  static async createComment(data) {
    return await Server.post('/comments/', data)
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }
}
