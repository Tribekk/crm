import Server from '@app/util/Server';

Server.Init();

export default class CommentService {
  static async download(file) {
    const url = `comments/files/${file.id}?t=${Date.now()}`;
    return Server.download(url, file.name);
  }
}
