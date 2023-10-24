import Server from '@app/util/Server';

Server.Init();

export default class ApiSettingsService {

  static async getPreScoringSettings(bankSlug) {
    return await Server.get(`/settings/pre-scoring/${bankSlug}`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async savePreScoringSetting(setting) {
    return await Server.post(`/settings/pre-scoring`, setting)
      .catch(error => {
        return Promise.reject(error.response ?? null);
      })
  }

}
