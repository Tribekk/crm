import Server from '@app/util/Server';

Server.Init();

export default class ApiLogFilingService {
  static async getList(data) {
    return await Server.post('/logs/filing', data)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getByBidId(bidId) {
    return await Server.get('/logs/filing/' + bidId)
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getSuccessByBidId(bidId) {
    return await Server.get('/logs/filing/' + bidId + '/success')
      .then((response) => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async applyLog(id) {
    return await Server.post('/logs/filing/apply/' + id)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
          return Promise.reject(error.response ?? null);
      })
  }

  static async resetBank(bidId) {
    return await Server.get(`/logs/filing/${ bidId }/reset`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static async changeExternalId(id, externalID) {
    return await Server.post('/logs/filing/update/' + id + '/externalID', { externalID })
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return error.response ?? null;
      })
  }

  static async repeatCreation(id) {
    return await Server.post('/logs/filing/repeat/' + id)
      .then(response => {
        return response.status === 200;
      })
      .catch(() => {
        return false;
      })
  }
}
