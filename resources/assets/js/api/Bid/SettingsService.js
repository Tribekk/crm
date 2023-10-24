import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiSettingsService {
  static getBankSettings(bidId) {
    return Server.get('/bids/' + bidId + '/bank-settings')
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }
}
