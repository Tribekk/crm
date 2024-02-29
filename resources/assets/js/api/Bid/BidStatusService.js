import Server from '@app/util/Server';

Server.Init();

export default class ApiBidStatusService {

  /**
   * Направить менеджеру
   *
   * @param {Object} bid
   *
   * @returns {Promise<*>}
   */
  static async passToBank(bid) {
    return await Server.post('/bids/' + bid.id + '/status/pass-to-bank').then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }

  /**
   * Одобрить
   *
   * @param id
   * @returns {Promise<*>}
   */
  static proposalAccepted(id) {
    return Server.post(`/bids/${id}/status/proposal-accepted`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Возврат на доработку
   *
   * @param id
   * @param comment
   * @returns {Promise<*>}
   */
  static returnedToRework(id, comment) {
    return Server.post(`/bids/${id}/status/return-to-rework`, {comment}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Отказ клиента
   *
   * @param id
   * @param data
   * @returns {Promise<*>}
   */
  static clientDecline(id, data) {
    return Server.post(`/bids/${id}/status/client-decline`, data).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Отказ банка
   *
   * @param id
   * @param reason
   * @returns {Promise<*>}
   */
  static decline(id, reason) {
    return Server.post(`/bids/${id}/status/decline`, {reason}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Взять в рассмотрение
   *
   * @param id
   * @returns {Promise<*>}
   */
  static review(id) {
    return Server.post(`/bids/${id}/status/review`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Подготовка условий
   *
   * @param id
   * @returns {Promise<*>}
   */
  static proposalPreparation(id) {
    return Server.post(`/bids/${id}/status/proposal-preparation`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Согласование
   *
   * @param id
   * @returns {Promise<*>}
   */
  static proposalSent(id) {
    return Server.post(`/bids/${id}/status/proposal-sent`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Предложен проект
   *
   * @param bidId
   * @param data
   * @returns {Promise<*>}
   */
  static async matching(bidId, data) {
    const formData = new FormData();
    formData.append('files[]', data.file);
    formData.set('name', data.name);
    return await Server.post('/bids/' + bidId + '/status/matching', formData).then(response => {
      return Promise.resolve(response.data.data);
    }).catch(error => {
      return Promise.reject(error);
    });
  }

  /**
   * Выдана
   *
   * @param id
   * @returns {Promise<*>}
   */
  static released(id) {
    return Server.post(`/bids/${id}/status/released`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Удалить
   *
   * @param id
   * @returns {Promise<*>}
   */
  static removed(id) {
    return Server.post(`/bids/${id}/status/removed`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
}
