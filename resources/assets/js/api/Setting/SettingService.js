import Server from '@app/util/Server';

Server.Init();

export default class SettingService {
  static async getSettings() {
    return await Server.get('settings').then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async updateSetting(name, value) {
    return await Server.post('settings', {name, value}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

}
