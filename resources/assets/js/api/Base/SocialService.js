import Server from '@app/util/Server';

Server.Init();

export default class SocialService {
  static async getTelegramLink() {
    return await Server.get('/auth/social/telegram/connect')
      .then(response => {
        return Promise.resolve(response.data.data)
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }

  static async disconnectTelegram() {
    return await Server.get('/auth/social/telegram/disconnect')
      .then(response => {
        return Promise.resolve(response.data.data)
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }

  static async validateTelegramHash(data) {
    return await Server.post('/auth/social/telegram/connect/validate', {auth: data})
      .then(response => {
        return Promise.resolve(response.data.data)
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }
}
