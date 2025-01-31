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

  static async upload(data) {
    const formData = new FormData();
    formData.set('file', data.file);
    return await Server.post('/auth/profile/image', formData).then(response => {
      return response.status === 200;
    }).catch((error) => {
      return error.response ?? null;
    });
  }

  static async removeImage() {
    return await Server.delete('/auth/profile/image').then(response => {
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

  static async agreeStock() {
    return await Server.post('/auth/stock/agree').then(response => {
      return response.status === 200
    }).catch((error) => {
      return error.response ?? null;
    })
  }
}
