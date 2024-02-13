import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiWalletService {

  static getWallet(bidId) {
    return Server.get('/bids/' + bidId + '/commission/wallet')
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

}
