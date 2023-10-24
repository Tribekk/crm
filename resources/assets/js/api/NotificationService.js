import Server from '@app/util/Server';

Server.Init();

export default class ApiNotificationService {
  static async all(filter = null) {
    return await Server.getSerializer('/notifications', filter)
      .then(response => {
        return response.data.data
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getNotificationSettings() {
    return await Server.get('/settings/notification')
      .then(response => {
        return response.data.data
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async markRead() {
    return await Server.post('/notifications/mark-read')
      .then(response => {
        return response.data.data
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
  static async update(field, value) {
    return await Server.post('/settings/notification', { field, value })
      .then(response => {
        return response.data.data
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }
}
