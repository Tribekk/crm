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

  static async changeReceive(receiveEmail) {
    return await Server.post('/auth/email/receive', {receiveEmail})
      .then(response => {
        return response.status === 200
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static async changePassword(data) {
    return await Server.post('/auth/password/change', data)
      .then(response => {
        return response.status === 200
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static async confirmPassword(data) {
    return await Server.post('/auth/password/confirm', data)
      .then(response => {
        if (response.status === 200){
          return Promise.resolve()
        }
        return Promise.reject()
      })
      .catch(() => {
        return Promise.reject()
      })
  }

  static async getActiveSession() {
    return await Server.get('/auth/sessions/active')
      .then(response => {
        return response.data.data
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static async deleteActiveSession(id) {
    return await Server.delete('/auth/sessions/active/' + id)
      .then(response => {
        return response.data.data
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static async sendUtm() {
    return await Server.post('/auth/utm')
      .then(response => {
        return response.status === 200
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static async sendClick(type) {
    return await Server.post('/auth/ab/click',{type})
      .then(response => {
        return response.status === 200
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static async agreeStock() {
    return await Server.post('/auth/stock/agree')
      .then(response => {
        return response.status === 200
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }
}
