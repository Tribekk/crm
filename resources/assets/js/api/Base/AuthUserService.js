import Server from '@app/util/Server';

Server.Init();

export default class AuthUserService {
  static async update(data) {
    return await Server.post('/auth/profile/update', data).then(response => {
      return response.status === 200;
    }).catch((error) => {
      return error.response ?? null;
    });
  }
  static async updateNotifications(data) {
    return await Server.post('/auth/profile/notifications', data).then(response => {
      return response.status === 200;
    }).catch((error) => {
      return error.response ?? null;
    });
  }

  static async changePassword(data) {
    return await Server.post('/auth/password/change', data).then(response => {
      return response.status === 200
    }).catch((error) => {
      return error.response ?? null;
    })
  }

  static async confirmPassword(data) {
    return await Server.post('/auth/password/confirm', data).then(response => {
      if (response.status === 200) {
        return Promise.resolve()
      }
      return Promise.reject()
    }).catch(() => {
      return Promise.reject()
    })
  }
}
