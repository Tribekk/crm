import Server from '@app/util/Server';

Server.Init();

export default class ApiContactService {
  static async getByCriteria(filter, sort, page, limit) {
    return await Server.getSerializer('/contacts', {filter, sort, page, limit}).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
  static async show(contactId) {
    return await Server.get(`/contacts/${contactId}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async update(contactId, data) {
    return await Server.patch(`/contacts/${contactId}`, data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async create(data) {
    return await Server.post('/contacts', data).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }

  static async getDeals(contactId) {
    return await Server.get(`/contacts/${contactId}/deals`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response ?? null);
    });
  }
}
