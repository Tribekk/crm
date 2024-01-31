import Server from '@app/util/ServerV2';
import qs from 'qs';

Server.Init();

export default class ApiBidService {

  static async getBid(id) {
    return await Server.get('/bids/' + id).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error);
    })
  }

  /**
   * @param {object} bid
   * @param {boolean} dispatch -  Отправить задачу отправки заявки на Робот в отложенные. Будет выполнено через job.
   *                              Если false, то отправка будет выполнена синхронно
   * @returns {Promise<void>}
   */
  static async saveBid(bid, dispatch = true) {
    return await Server.post('/bids/' + bid.id + '?dispatch=' + (+dispatch), bid).then(() => {
      return Promise.resolve();
    }).catch(error => {
      return Promise.reject(error);
    })
  }

  /**
   * @param {Object} bid
   *
   * @returns {Promise<*>}
   */
  static async passToBank(bid) {
    return await Server.post('/bids/' + bid.id + '/status/pass-to-bank').then(response => {
      return Promise.resolve(response.data.data.status);
    }).catch(error => {
      return Promise.reject(error);
    });
  }

  static goProposalAccepted(id) {
    return Server.post(`/bids/${id}/status/proposal-accepted`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  /**
   * Отправить документы в банк
   * больше никаких действий не совершается
   * @param bid
   * @returns {Promise<*>}
   */
  static async sendDocumentsToBank(bid) {
    return await Server.post('/bids/' + bid.id + '/documents/questionnaire/send-docs-in-bank').then(() => {
      return Promise.resolve();
    }).catch(error => {
      return Promise.reject(error);
    });
  }

  static async proposeProject(bidId, data) {
    const formData = new FormData();
    formData.set('file', data.file);
    formData.set('comment', data.comment);
    formData.set('name', data.name);

    return await Server.post('/bids/' + bidId + '/status/matching', formData).then(response => {
      return Promise.resolve(response.data.data.status);
    }).catch(error => {
      return Promise.reject(error);
    });
  }

  /**
   * Получить данные по комиссии с домена банка
   *
   * @param bidId
   * @returns {Promise<*>}
   */
  static async getCommission(bidId) {
    return await Server.get('/bids/' + bidId + '/commission').then(response => {
      return Promise.resolve(response.data);
    }).catch((error) => {
      return error.response ?? null;
    });
  }

  static changeAgentRateByBid(bidId, data) {
    return Server.post('/bids/' + bidId + '/commission/agent-rate/change', data).then(response => {
      return Promise.resolve(response.data.data);
    });
  }

  /**
   * @param bidId
   * @param urgencyLevel
   */
  static changeUrgencyLevel(bidId, urgencyLevel) {
    return Server.post(`/bids/${bidId}/urgency-level`, {urgencyLevel}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  /**
   * @param bidId
   * @param period
   * @param year
   */
  static addPeriod(bidId, period, year) {
    return Server.post(`/bids/${bidId}/add-new-period`, {period, year}).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static getBidUserInfo(bidId) {
    return Server.get(`/bids/${bidId}/users/info`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static getBidPossibleAgents(bidId) {
    return Server.get(`/bids/${bidId}/users/agents`).then(response => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  static setUserForBid(bidId, userId) {
    return Server.post(`/bids/${bidId}/users/agents`, {userId});
  }

  static getPostScoringResult(bidId) {
    return Server.get(`/bids/${bidId}/postscore/result`).then(response => {
      return response.data.data;
    })
  }
}
