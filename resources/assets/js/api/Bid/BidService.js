import Server from '@app/util/ServerV2';
import qs from 'qs';

Server.Init();

export default class ApiBidService {

  static async getBid(id) {
    return await Server.get('/bids/' + id)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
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
    return await Server.post('/bids/' + bid.id + '?dispatch=' + (+dispatch), bid)
      .then(() => {
        return Promise.resolve();
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  /**
   * @param {Object} bid
   *
   * @returns {Promise<*>}
   */
  static async passToBank(bid) {
    return await Server.post('/bids/' + bid.id + '/travel/pass-to-bank')
      .then(response => {
        return Promise.resolve(response.data.data.status);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static goProposalAccepted(id) {
    return Server.post(`/bids/${ id }/status/proposal-accepted`)
    .then(response => {
      return Promise.resolve(response.data.data);
    })
    .catch((error) => {
      return Promise.reject(error.response ?? null);
    })
  }

  /**
   * Возврат с Доработки
   *
   * @param {Object} bid
   *
   * @returns {Promise<*>}
   */
  static async returnFromRework(bid) {
    return await Server.post('/bids/' + bid.id + '/travel/return-from-rework')
      .then(response => {
        return Promise.resolve(response.data.data.status);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async returnToDraft(bid) {
    return await Server.post('/bids/' + bid.id + '/travel/return-to-draft')
      .then(response => {
        return Promise.resolve(response.data.data.status);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  /**
   * Отправить документы в банк
   * больше никаких действий не совершается
   * @param bid
   * @returns {Promise<*>}
   */
  static async sendDocumentsToBank(bid) {
    return await Server.post('/bids/' + bid.id + '/documents/questionnaire/send-docs-in-bank')
      .then(() => {
        return Promise.resolve();
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async returnForApproval(bid) {
    return await Server.post('/bids/' + bid.id + '/travel/return-for-approval')
      .then(response => {
        return Promise.resolve(response.data.data.status);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async passToBankWithSignature(bid, data) {
    return await Server.post('/bids/' + bid.id + '/travel/pass-to-bank-with-signature', data)
      .then(response => {
        return Promise.resolve(response.data.data.status);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async passToReviewFromRework(bidId) {
    return await Server.post('/bids/' + bidId + '/travel/pass-to-review-from-rework')
      .then(response => {
        return Promise.resolve(response.data.data.status);
      });
  }

  static async obtainAutoOffer(bidId) {
    return await Server.post('/bids/' + bidId + '/travel/obtain-auto-offer')
      .then(response => {
        return Promise.resolve(response.data.data.status);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async acceptOffer(bidId) {
    return await Server.post('/bids/' + bidId + '/travel/accept-offer')
      .then(response => {
        return Promise.resolve(response.data.data.status);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async acceptOfferWithSignature(bidId, data) {
    return await Server.post('/bids/' + bidId + '/travel/accept-offer-with-signature', data)
      .then(response => {
        return Promise.resolve(response.data.data.status);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

  static async proposeProject(bidId, data) {
    const formData = new FormData();
    formData.set('file', data.file);
    formData.set('comment', data.comment);

    return await Server.post('/bids/' + bidId + '/travel/propose-project', formData)
      .then(response => {
        return Promise.resolve(response.data.data.status);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }



  /**
   * Получить данные по комиссии с домена банка
   *
   * @param bidId
   * @returns {Promise<*>}
   */
  static async getCommission(bidId) {
    return await Server.get('/bids/' + bidId + '/commission')
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static applyFinalCommission(bidId, data) {
    return Server.post('/bids/' + bidId + '/commission/final-commission', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static changeAgentRateByBid(bidId, data) {
    return Server.post('/bids/' + bidId + '/commission/agent-rate/change', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static resetToBase(bidId) {
    return Server.post('/bids/' + bidId + '/commission/reset-to-base')
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static addAgentComment(bidId, data) {
    return Server.post('/bids/' + bidId + '/agent/comments', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static getClientSigningHash(bidId, params = null) {
    let query = '';
    if (params) {
      query = '?' + qs.stringify(params);
    }
    return Server.get('/bids/' + bidId + '/client-signing-hash' + query)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static linkPreCheck(bidId) {
    return Server.post('/bids/' + bidId + '/link-pre-check')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response.data ?? null);
      })
  }

  static getClientAuthToken(signingHash) {
    return Server.get('/client/auth-by-hash?hash=' + signingHash)
      .then(response => {
        const data = response.data.data;
        return Promise.resolve({token: data.token, bidId: data.bid_id, page: data.page});
      })
  }

  /**
   * @param int bidId
   * @param string urgencyLevel
   */
  static changeUrgencyLevel(bidId, urgencyLevel) {
    return Server.post(`/bids/${bidId}/urgency-level`, {urgencyLevel})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * @param int bidId
   * @param string urgencyLevel
   */
  static addPeriod(bidId, period, year) {
    return Server.post(`/bids/${bidId}/add-new-period`, {period, year})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static getBidUserInfo(bidId) {
    return Server.get(`/bids/${bidId}/users/info`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static getBidPossibleAgents(bidId) {
    return Server.get(`/bids/${bidId}/users/agents`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static setUserForBid(bidId, userId) {
    return Server.post(`/bids/${bidId}/users/agents`, {userId});
  }

  static getAttachedBids(bidId) {
    return Server.get(`/bids/${bidId}/attached-bids`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }

  /**
   * Отправить заявку по ее персональному маршруту
   *
   * @param {integer} bidId
   * @param {array} selectedBanks
   * @returns {*}
   */
  static hitTheRoad(bidId, selectedBanks = []) {
    return Server.post(`/bids/${bidId}/status/hit-the-road`, {selectedBanks})
      .then(response => {
        return response.data.data;
      })
  }

  static getPostScoringResult(bidId) {
    return Server.get(`/bids/${bidId}/postscore/result`)
      .then(response => {
        return response.data.data;
      })
  }

  /**
   * @param {number} bidId
   * @param {array} bankSlugs
   *
   * @returns {Promise}
   */
  static saveSelectedBanks(bidId, bankSlugs) {
    return Server.post(`/bids/${bidId}/selected-banks`, {bankSlugs});
  }

}
