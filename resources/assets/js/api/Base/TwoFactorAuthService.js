import Server from '@app/util/Server';

Server.Init();

export default class TwoFactorAuthService {
  static async getQrCode() {
    return await Server.get('/auth/two-factor/qr-code')
      .then(response => {
        return Promise.resolve(response.data.data)
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }

  static async getSetupKey() {
    return await Server.get('/auth/two-factor/secret-key')
      .then(response => {
        return Promise.resolve(response.data.data.secretKey)
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }

  static async loadRecoveryCodes() {
    return await Server.get('/auth/two-factor/recovery-codes')
      .then(response => {
        return Promise.resolve(response.data.data.items)
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }

  static async generateRecoveryCodes() {
    return await Server.post('/auth/two-factor/recovery-codes')
      .then(response => {
        return Promise.resolve(response.data.data)
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }

  static async enableTwoFactor() {
    return await Server.post('/auth/two-factor/authentication')
      .then(response => {
        return Promise.resolve(response.data.data)
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }

  static async confirmedCodeTwoFactor(data) {
    return await Server.post('/auth/two-factor/authentication/confirmed',data)
      .then(response => {
        if (response.status === 200){
          return Promise.resolve()
        }
        return Promise.reject()
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }

  static async disableTwoFactor() {
    return await Server.delete('/auth/two-factor/authentication')
      .then(response => {
        return Promise.resolve(response.data.data)
      })
      .catch((error) => {
        return Promise.reject(error);
      })
  }

}
