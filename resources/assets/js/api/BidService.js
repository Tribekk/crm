import Server from '@app/util/Server';

Server.Init();

export default class ApiBidService {
  static create(data) {
    return Server.post('/bids/create', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * Получить список принципалов, которые уже использовались пользователем
   * @returns {Promise<unknown>}
   */
  static getUsedPrincipalsList() {
    return Server.get('/bids/get-used-principals-list')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static updateFieldBid(data) {
    return Server.post(`/bids/${ data.bidId }/update-field`, data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static toggleUrgency(bidId) {
    return Server.post(`/bids/${ bidId }/toggle-urgency`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static upload(id, bankSlug, abandoned = false) {
    return Server.post('/bids/' + id + '/upload', {bankSlug, abandoned})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static remove(id) {
    return Server.delete(`/bids/${ id }`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error)
      })
  }

  /**
   * Получить данные по комиссии с домена банка
   *
   * @param bidId
   * @returns {Promise<*>}
   */
  static async getScore(bidId) {
    return await Server.get('/bids/' + bidId + '/scoring')
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static removeGroupBid(groupId) {
    return Server.delete(`/group-bid/` + groupId + `/remove`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error)
      })
  }

  static returnedToRework(id, comment) {
    return Server.post(`/bids/${ id }/status/return-to-rework`, { comment })
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static notActual(id, data) {
    return Server.post(`/bids/${ id }/status/not-actual`, data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static bankDecline(id, comment) {
    return Server.post(`/bids/${ id }/status/decline`, {comment})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
  static goToReview(id) {
    return Server.post(`/bids/${ id }/status/review`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
  static goToProposalPreparation(id) {
    return Server.post(`/bids/${ id }/status/proposal-preparation`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
  static goProposalSent(id) {
    return Server.post(`/bids/${ id }/status/proposal-sent`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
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
  static goReleased(id) {
    return Server.post(`/bids/${ id }/status/released`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
  static async selectOffer(bidId, data) {
    return await Server.post(`/bids/${ bidId }/bank/select`, data)
      .then(response => {
        return response.status === 200;
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async all(data) {
    return await Server.post('/bids', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getAgents(data) {
    return await Server.post('/bids/agents', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async allAbandoned(data) {
    return await Server.post('/bids/abandoned', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getContinueInfo(bidId) {
    return await Server.get('/bids/' + bidId + '/continue')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getBid(id) {
    return await Server.get('/bids/' + id)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getBidToken(id) {
    return await Server.get('/bids/' + id + '/token')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error)
      })
  }

  static async syncFromBank(id) {
    return await Server.get('/bids/' + id + '/sync')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error)
      })
  }

  static async turnFavorite(id) {
    return await Server.post('/bids/' + id + '/favorite')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async currentBidStatuses() {
    return await Server.get('/bids/currentBidStatuses')
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getBidsComments(ids) {
    return await Server.post('/bids/comments', {
      subjectType: 'bid',
      subjectIds: ids,
    })
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getBidsMessages(ids) {
    return await Server.post('/bids/discussion', {
      bidIds: ids,
    })
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getBidComments(id) {
    return await Server.get('/bids/' + id + '/comments', {
      params: {
        subjectType: 'bid',
        subjectId: id,
      }
    })
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getLastBidComment(id) {
    return await Server.get('/bids/' + id + '/comments/get-last-comment', {
      params: {
        subjectType: 'bid',
        subjectId: id,
      }
    })
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async setBidComment(bidId, data) {
    return await Server.post('/bids/' + bidId + '/comments', data)
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static verificationPassed(bidId) {
    return Server.get(`/bids/${bidId}/verify`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async managerMe(id) {
    return await Server.post('/bids/' + id + '/manager/me')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async curatorMe(id) {
    return await Server.post('/bids/' + id + '/curator/me')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async removeManager(id) {
    return await Server.post('/bids/' + id + '/manager/remove')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }

  static async removeCurator(id) {
    return await Server.post('/bids/' + id + '/curator/remove')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }

  static async getBidHistoryYoRobot(id) {
    return await Server.get('/bids/' + id + '/history/yoRobot')
      .then(response => {
        return Promise.resolve(response.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static getBidAgentInfo(id) {
    return Server.get('/bids/' + id + '/agent-info')
      .then(response => {
        return Promise.resolve(response.data.data.info);
      });
  }

  static changeActiveAt(id, data) {
    return Server.post('/bids/' + id + '/change-active', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static switchToAlternative(id) {
    return Server.post('/bids/' + id + '/switch-to-alternative')
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
