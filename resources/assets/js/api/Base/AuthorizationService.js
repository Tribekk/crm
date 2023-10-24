import Server from '@app/util/Server.js';

Server.Init();

export default class AuthorizationService {
  /**
   * Авторизация пользователя
   * @param email
   * @param password
   * @returns {Promise<*>}
   */
  static async loginUser(email, password) {

    await Server.get('/csrf-cookie')

    return await Server.post('/auth/login', {email, password})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })

  }

  /**
   * Авторизация пользователя
   * @returns {Promise<*>}
   * @param hash
   */
  static async loginByHash(hash) {
    return await Server.post('/auth/by-hash/' + hash)
      .then(response => {
        return response.data.data;
      })
      .catch(() => {
        return false;
      })
  }

  /**
   * Авторизация пользователя
   * @returns {Promise<*>}
   * @param data
   */
  static async confirm2faCode(data) {
    return await Server.post('/auth/two-factor/challenge', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Отправить ссылку на восстановление пароля
   * @param email
   * @returns {Promise<*>}
   */
  static async sendResetPasswordLink(email) {
    return await Server.post('/auth/forgot-password', {email})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Отправить код подтверждения на телефон
   * @param phone
   * @param email
   * @returns {Promise<*>}
   */
  static async sendVerifyCode(phone, email = null) {
    return await Server.post('/auth/verify-code/send', {phone, email})
      .then(response => {
        return response.status === 200;
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Отправить код подтверждения на телефон
   * @param code
   * @returns {Promise<*>}
   */
  static async confirmVerifyCode(phone, code) {
    return await Server.post('/auth/verify-code/confirm', {phone, code})
      .then(response => {
        return response.status === 200;
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Сброс пароля
   * @param data
   * @returns {Promise<*>}
   */
  static async resetPassword(data) {
    return await Server.post('/auth/reset-password', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Разовтаризация
   * @returns {Promise<*>}
   */
  static async logout() {
    return await Server.post('/auth/logout')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async registerUser(data) {
    return await Server.post('/auth/register', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error ?? null);
      })
  }
}
